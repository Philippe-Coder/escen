<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Enums\PaperEnum;
use App\Enums\PaperValidationStatutEnum;
use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Http\Requests\VehicleValidationRequest;
use App\Models\Log;
use App\Models\Paper;
use App\Models\Vehicle;
use App\Notifications\Validations\Vehicles\PaperUnValidatedNotification;
use App\Notifications\Validations\Vehicles\PaperValidatedNotification;
use App\Notifications\Validations\Vehicles\VehicleVerificationSuspendedNotification;
use App\Notifications\Validations\Vehicles\VehicleVerifiedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
	/**
	 * Affiche la liste des véhicules non vérifiés.
	 *
	 * @return View
	 */
	public function unverified(): View
	{
		session()->put('ShowButton', true); // Active l'affichage du bouton dans la vue.
		return view('vehicles.unverified')
			->with(
				'vehicles',
				Vehicle::query()
					->with('image') // Charge l'image associée à chaque véhicule.
					->with('user') // Charge l'utilisateur associé au véhicule.
					->whereNot('status', VehicleValidationStatutEnum::ACCEPTED) // Filtre les véhicules non validés.
					->orderByDesc('created_at') // Trie par date de création.
					->paginate(20) // Paginate les résultats.
			)->with('meta',
				[
					'title' => __('Demandes de confirmation'),
					'page_name' => __('Nouvelles demandes'),
					'breadcrumbs' => [
						[
							'url' => route('vehicles.unverified'),
							'text' => __('Véhicules'),
						],
						__('Nouvelles demandes'),
						__('Liste'),
					]
				]
			);
	}

	/**
	 * Affiche la liste des véhicules vérifiés.
	 *
	 * @return View
	 */
	public function verified(): View
	{
		return view('vehicles.verified')
			->with(
				'vehicle',
				Vehicle::query()
					->where('status', VehicleValidationStatutEnum::ACCEPTED) // Filtre les véhicules validés.
					->with('image', 'user') // Charge les images et l'utilisateur associé.
					->get()
			);
	}

	/**
	 * Affiche la liste des véhicules temporairement refusés.
	 *
	 * @return View
	 */
	public function temporallyRejected(): View
	{
		return view('vehicles.rejected')
			->with(
				'vehicles',
				Vehicle::query()
					->with('images') // Charge les images des véhicules.
					->where('status', VehicleValidationStatutEnum::TEMPORALLY_REFUSED) // Filtre les véhicules temporairement refusés.
					->orderBy('validated_at') // Trie par date de validation.
					->get()
			);
	}

	/**
	 * Affiche la liste des véhicules catégoriquement refusés.
	 *
	 * @return View
	 */
	public function categoricallyRejected(): View
	{
		return view('vehicles.show')
			->with(
				'vehicles',
				Vehicle::query()
					->with('images') // Charge les images des véhicules.
					->where('status', VehicleValidationStatutEnum::REFUSED) // Filtre les véhicules catégoriquement refusés.
					->orderBy('validated_at') // Trie par date de validation.
					->get()
			);
	}

	/**
	 * Affiche la page de validation d'un véhicule.
	 *
	 * @param Vehicle $vehicle
	 * @return View
	 */
	public function showValidation(Vehicle $vehicle): View
	{
		return view('vehicles.validate')
			->with('vehicle', $vehicle->load('papers.images')->load('image')) // Charge les papiers et les images associés au véhicule.
			->with('images:type,imageable_id,imageable_type,image_path', 'user') // Charge les informations supplémentaires.
			->with('types', VehicleValidationStatutEnum::only([2, 3])); // Charge les types de validation disponibles.
	}

	/**
	 * Enregistre la validation ou l'invalidation d'un véhicule.
	 *
	 * @param Request $request
	 * @param Vehicle $vehicle
	 * @return RedirectResponse
	 */
	public function storeAllPapersValidation(Request $request, Vehicle $vehicle): RedirectResponse
	{
		// Valide les données de la requête.
		$request->validate([
			'decision' => ['required', 'in:1,0'],
			'type' => ['nullable', 'required_if:decision,0', Rule::enum(VehicleValidationStatutEnum::class)],
			'motif' => ['nullable', 'required_if:decision,0', 'string']
		], [
			'decision.in' => __("Une erreur s'est produite. Veuillez rafraîchir la page et réessayez"),
			'required_if' => __("Le motif et le type de décision sont obligatoires dans le cas d'une invalidation")
		]);

		// Détermine la décision prise (accepté ou temporairement refusé).
		$decision = $request->boolean('decision') === true ? VehicleValidationStatutEnum::ACCEPTED : $request->enum('type', VehicleValidationStatutEnum::class);

		// Met à jour les informations du véhicule en fonction de la décision.
		$vehicle->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
			'status' => $decision,
			'motif' => $request->input('motif')
		]);

		$user = $vehicle->user;
		// Notifie l'utilisateur en fonction de la décision.
		if ($decision === VehicleValidationStatutEnum::ACCEPTED) {
			$user->notify(new VehicleVerifiedNotification($vehicle->fullInformations, $user->locale->camelLowerName()));
			Log::create(
				LogActionTypeEnum::UPDATE,
				"Validation des papiers de véhicule",
				"$vehicle->fullInformations"
			);

			$vehicle->papers()->update([
				'validated_at' => now(),
				'admin_id' => auth()->id(),
				'status' => PaperValidationStatutEnum::ACCEPTED,
				'is_fresh' => false,
			]);

		} else {
			$vehicle->papers()->update([
				'validated_at' => now(),
				'admin_id' => auth()->id(),
				'status' => PaperValidationStatutEnum::REFUSED,
				'is_fresh' => false,
			]);

			$user->notify(new VehicleVerificationSuspendedNotification(
				$vehicle->fullInformations,
				$request->input('motif'),
				$user->locale
			));

			Log::create(
				LogActionTypeEnum::UPDATE,
				'Invalidation des papiers de véhicule',
				"$vehicle->fullInformations"
			);
		}

		// Redirige vers la page des véhicules non vérifiés avec un message de succès.
		return to_route('vehicles.unverified')->with('success', __('Les informations du véhicule ont été ' . $decision->value));
	}


	/**
	 * Enregistre la validation ou l'invalidation d'un papier de véhicule.
	 *
	 * @param VehicleValidationRequest $request
	 * @param Vehicle $vehicle
	 * @param Paper $paper
	 * @return RedirectResponse
	 */
	public function storeOnePaperValidation(VehicleValidationRequest $request, Vehicle $vehicle, Paper $paper): RedirectResponse
	{
		// Détermine la décision prise (accepté ou temporairement refusé).
		$decision = $request->boolean('decision') === true ? VehicleValidationStatutEnum::ACCEPTED : $request->enum('type', VehicleValidationStatutEnum::class);

//		dd($request->all());

		$paper->update([
			'validated_at' => now(),
			'admin_id' => auth()->id(),
			'status' => $paperStatus = $request->boolean("decision") ? PaperValidationStatutEnum::ACCEPTED : PaperValidationStatutEnum::REFUSED,
			'is_fresh' => false,
			'motif' => $request->input('motif')
		]);

		// Notifie l'utilisateur en fonction de la décision.
		if ($paperStatus === PaperValidationStatutEnum::ACCEPTED) {
			($user = $vehicle->user)->notify(new PaperValidatedNotification($paper->type, $vehicle->fullInformations, $user->locale));
			Log::create(
				LogActionTypeEnum::UPDATE,
				"Validation d'un papier de véhicule",
				"{$paper->type->translated()} du véhicule $vehicle->fullInformations"
			);
		} else {
			($user = $vehicle->user)->notify(new PaperUnValidatedNotification(
				$paper->type,
				$vehicle->fullInformations,
				$user->locale,
				$request->input("motif")
			));

			$vehicle->update([
				'validated_at' => null,
				'admin_id' => null,
				'status' => VehicleValidationStatutEnum::REFUSED
			]);

			Log::create(
				LogActionTypeEnum::UPDATE,
				"Invalidation d'un papier de véhicule",
				"{$paper->type->translated()} du véhicule $vehicle->fullInformations"
			);
		}

		if ($vehicle->hasAllRequiredValidPapers()) {
			$vehicle->update([
				'validated_at' => now(),
				'admin_id' => auth()->id(),
				'status' => VehicleValidationStatutEnum::ACCEPTED
			]);

			$user->notify(new VehicleVerifiedNotification($vehicle->fullInformations, $user->locale->camelLowerName()));
			Log::create(LogActionTypeEnum::UPDATE, "Autorisation à rejoindre la flotte", $vehicle->fullInformations);
		}


		return back()->with('success', __('Les informations du véhicule ont été ' . $decision->value));
	}

	/**
	 * Affiche les détails d'un véhicule.
	 *
	 * @param Vehicle $vehicle
	 * @return View
	 */
	public function show(Vehicle $vehicle): View
	{
		return view('vehicles.validate')
			->with('types', VehicleValidationStatutEnum::only([2, 3])) // Charge les types de validation.
			->with('vehicle', $vehicle); // Charge le véhicule sélectionné.
	}

	/**
	 * Affiche la liste des validations effectuées par l'utilisateur connecté.
	 *
	 * @return View
	 */
	public function myValidations(): View
	{
		session()->put('ShowButton', false); // Désactive l'affichage du bouton dans la vue.
		return view('vehicles.unverified')->with(
			'vehicles',
			Vehicle::query()->whereNotNull('validated_at') // Filtre les véhicules validés.
			->where('admin_id', auth()->id()) // Filtre par l'admin connecté.
			->paginate() // Paginate les résultats.
		)->with('meta', [
			'title' => __('Mes validations'),
			'page_name' => __('Mes validations'),
			'breadcrumbs' => [
				[
					'url' => route('vehicles.unverified'),
					'text' => __('Véhicules'),
				],
				__('Mes validations'),
				__('Liste'),
			]
		]);
	}

	/**
	 * Recherche les véhicules non vérifiés en fonction du type.
	 *
	 * @param Request $request
	 * @return View
	 */
	public function search(Request $request): View
	{
		return view('vehicles.unverified')->with([
			'vehicles' => Vehicle::query()
				->when(
					$request->input('type') !== 'all',
					fn(Builder $builder) => $builder->where('type', $request->enum('type', TypeVehicleEnum::class)), // Filtre par type de véhicule.
				)
				->paginate(), // Paginate les résultats.
		]);
	}

	public function expiredInsurance(): View
	{
		$vehicles = Vehicle::query()
			->with('papers')
			->whereRelation('papers', function ($builder) {
				$builder->where('type', PaperEnum::ASSURANCE)
					->whereDate('expiration_date', '<', today());
			})
			->paginate();
		return view('vehicles.unverified')->with('vehicles', $vehicles)->with('meta',
			[
				'title' => __('Assurances expirées'),
				'page_name' => __('Assurances expirées'),
				'breadcrumbs' => [
					[
						'url' => route('vehicles.unverified'),
						'text' => __('Véhicules'),
					],
					__('Assurances expirées'),
					__('Liste'),
				]
			]
		);
	}
}
