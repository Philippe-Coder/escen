<?php

namespace App\Http\Controllers;

use App\Enums\TypeRoleEnum;
use App\Enums\UserValidationStatutEnum;
use App\Mail\UserAccountSuccessfullyCertifiedMail;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\User;
use App\Notifications\AccountActivatedNotification;
use App\Notifications\AccountDeactivatedNotification;
use App\Notifications\Validations\Users\AccountVerificationSuspendedNotification;
use App\Notifications\Validations\Users\AccountVerifiedNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{RedirectResponse, Request};
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
	/**
	 * Affiche la liste de tous les utilisateurs.
	 *
	 * @return View
	 */
	public function index(): View
	{
		return view('users.index')
			->with('users', User::query()
				->with('images', 'department', 'impactFamily') // Charge les relations
				->latest()
				->get()
			);
	}

	/**
	 * Affiche la liste des utilisateurs dont l'identité n'a pas encore été validée.
	 *
	 * @return View
	 */
	public function unverified(): View
	{
		return view('users.unverified')->with('users', User::query()
			->withoutGlobalScope(UserChurchDataOnly::class)
			->with('images', 'department', 'impactFamily') // Charge les images associées à ces utilisateurs.
			->whereNull('validated_at') // Sélectionne uniquement les utilisateurs non validés.
			->where(fn(Builder $builder) => $builder
				->orWhere('impact_family_id', auth()->user()->impact_family_id ?? uniqid())
				->orWhere('department_id', auth()->user()->department_id ?? uniqid())
				->when(
					auth()->user()->role->isAbove(TypeRoleEnum::ADMIN),
					fn($builder) => $builder->orWhere(
						'church_id',
						auth()->user()->current_church ?? auth()->user()->church_id ?? uniqid(),
					),
				)
			)
			->latest()
			->get()
		);
	}

	/**
	 * Affiche la liste des utilisateurs dont l'identité a été validée.
	 *
	 * @return View
	 */
	public function verified(): View
	{
		return view('users.verified')
			->with('users', User::query()
				->whereNotNull('validated_at') // Sélectionne les utilisateurs qui ont été validés.
				->with('images') // Charge les images associées.
				->get()
			);
	}

	/**
	 * Affiche la liste des utilisateurs dont l'identité a été temporairement refusée.
	 *
	 * @return View
	 */
	public function temporallyRejected(): View
	{
		return view('users.rejected')
			->with('users', User::query()->with('validator:id,lastname,firstname') // Charge les informations du validateur.
			->with('images') // Charge les images des utilisateurs.
			->with('department:id,name') // Charge les informations du département.
			->where('status', UserValidationStatutEnum::TEMPORALLY_REFUSED) // Filtre par statut "refusé temporairement".
			->orderBy('validated_at') // Trie par date de validation.
			->get()
			);
	}

	/**
	 * Affiche la liste des utilisateurs dont l'identité a été catégoriquement refusée.
	 *
	 * @return View
	 */
	public function categoricallyRejected(): View
	{
		return view('users.rejected')
			->with('users', User::query()->with('validator:id,lastname,firstname') // Charge les informations du validateur.
			->with('images') // Charge les images des utilisateurs.
			->with('department:id,name') // Charge les informations du département.
			->where('status', UserValidationStatutEnum::REFUSED) // Filtre par statut "refusé catégoriquement".
			->orderBy('validated_at') // Trie par date de validation.
			->get()
			);
	}

	/**
	 * Affiche les détails d'un utilisateur spécifique pour la validation.
	 *
	 * @param User $user
	 * @return View
	 */
	public function showValidation(User $user): View
	{
		if ($user->getAttribute('church_id') !== auth()->user()->church_id)
			abort(403); // Vérifie que l'utilisateur appartient à la même église que l'utilisateur connecté.

		return view('users.validate')
			->with('user', $user)
			->with('types', UserValidationStatutEnum::only([2, 3])); // Charge les types de validation disponibles.
	}

	/**
	 * Enregistre la décision de validation ou d'invalidation d'un utilisateur.
	 *
	 * @param Request $request
	 * @param User $user
	 * @return RedirectResponse
	 */
	public function storeValidation(Request $request, User $user): RedirectResponse
	{
		if ($user->getAttribute('church_id') !== $request->user()->church_id)
			abort(403); // Vérifie que l'utilisateur appartient à la même église que l'utilisateur connecté.

		// Valide les données de la requête.
		$request->validate([
			'decision' => ['required', 'in:1,0'],
			'type' => ['nullable', 'required_if:decision,0', Rule::enum(UserValidationStatutEnum::class)],
			'motif' => ['nullable', 'required_if:decision,0', 'string']
		], [
			'decision.in' => __("Une erreur s'est produite. Veuillez rafraîchir la page et réessayez"),
			'required_if' => __("Le motif et le type de décision sont obligatoires dans le cas d'une invalidation")
		]);

		// Détermine la décision prise (acceptée ou refusée temporairement).
		$decision = $request->boolean('decision') === true ? UserValidationStatutEnum::ACCEPTED : $request->enum('type', UserValidationStatutEnum::class);

		// Met à jour les informations de l'utilisateur en fonction de la décision prise.
		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id,
			'status' => $decision,
			'motif' => $request->input('motif'),
			'can_update_profile' => $request->enum('type', UserValidationStatutEnum::class) !== UserValidationStatutEnum::TEMPORALLY_REFUSED
		]);

		// Notifie l'utilisateur en fonction de la décision.
		if ($decision === UserValidationStatutEnum::ACCEPTED) {
			$user->notify(new AccountVerifiedNotification($user->locale->camelLowerName()));
			Mail::to($user)->send(new UserAccountSuccessfullyCertifiedMail($user->getFullName(), $user->locale));
			$user->papers()->update(['is_valide' => true]);
		} elseif ($decision === UserValidationStatutEnum::TEMPORALLY_REFUSED) {
			$user->notify(new AccountVerificationSuspendedNotification($user->locale->camelLowerName()));
		}

		// Redirige vers la page des utilisateurs non validés avec un message de succès.
		return to_route('users.unverified')->with('success', __("L'identité de l'utilisateur a été " . $decision->value));
	}

	/**
	 * Affiche les détails d'un utilisateur spécifique.
	 *
	 * @param User $user
	 * @return View
	 */
	public function show(User $user): View
	{
		return view('users.show')->with('user', $user); // Charge la vue avec les détails de l'utilisateur.
	}

	/**
	 * Affiche la liste des validations effectuées par l'utilisateur connecté.
	 *
	 * @return View
	 */
	public function myValidations(): View
	{
		return view('users.my-verifications')->with('users', request()->user()->validated()->with('images')->get()); // Charge les validations de l'utilisateur.
	}

	/**
	 * Activer un compte utilisateur.
	 *
	 * @param User $user
	 * @return RedirectResponse
	 */
	public function activate(User $user): RedirectResponse
	{
		if ($user->activate()) {
			// Envoyer une notification à l'utilisateur
			$user->notify(new AccountActivatedNotification());
			
			return redirect()->back()->with('success', 'Le compte de ' . $user->getFullName . ' a été activé avec succès.');
		}

		return redirect()->back()->with('error', 'Erreur lors de l\'activation du compte.');
	}

	/**
	 * Désactiver un compte utilisateur.
	 *
	 * @param User $user
	 * @return RedirectResponse
	 */
	public function deactivate(User $user): RedirectResponse
	{
		if ($user->deactivate()) {
			// Envoyer une notification à l'utilisateur
			$user->notify(new AccountDeactivatedNotification());
			
			return redirect()->back()->with('success', 'Le compte de ' . $user->getFullName . ' a été désactivé avec succès.');
		}

		return redirect()->back()->with('error', 'Erreur lors de la désactivation du compte.');
	}

	/**
	 * Basculer l'état d'activation d'un compte utilisateur.
	 *
	 * @param User $user
	 * @return RedirectResponse
	 */
	public function toggleActive(User $user): RedirectResponse
	{
		$wasActive = $user->active;
		$action = $wasActive ? 'désactivé' : 'activé';
		
		if ($user->toggleActive()) {
			// Envoyer la notification appropriée
			if ($wasActive) {
				$user->notify(new AccountDeactivatedNotification());
			} else {
				$user->notify(new AccountActivatedNotification());
			}
			
			return redirect()->back()->with('success', 'Le compte de ' . $user->getFullName . ' a été ' . $action . ' avec succès.');
		}

		return redirect()->back()->with('error', 'Erreur lors de la modification du statut du compte.');
	}
}
