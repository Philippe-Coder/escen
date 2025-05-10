<?php

namespace App\Http\Controllers;

use App\Enums\{TypeImageEnum, TypeRoleEnum, UserValidationStatutEnum};
use App\Models\{Department, ImpactFamily, User};
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\View\View;
use MongoDB\Laravel\Eloquent\Builder;

/**
 * Contrôleur responsable de la gestion des utilisateurs de l'application mobile.
 */
class MobileAppUserController extends Controller
{
	/**
	 * Affiche la liste des utilisateurs de l'application mobile avec leurs informations associées.
	 *
	 * @return View La vue avec la liste des utilisateurs.
	 */
	public function index(Request $request): View
	{
//		dd($request->get("department") !== "*");
		$query = User::query()
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church', fn(BelongsTo $builder) => $builder->with('responsable')->select('id', 'name', 'admin_id'))
			->when(
				request()->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN),
				fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)
			);

		return view('app-users.index')
			->with(
				'users', $query
				->where(function (Builder $builder) use ($request) {
					// Département
					$builder->orWhere(
						function (Builder $builder) use ($request) {
							if (($department = $request->get('department')) && $department !== "*") {
								$builder->where('department_id', $department);
							}

							// Famille d’impact
							if (($impactFamily = $request->get('impact_family')) && $impactFamily !== "*") {
								$builder->where('impact_family_id', $impactFamily);
							};
						}
					);

					// Statut (appliquer le filtre uniquement si ce n’est pas '*')
					$status = $request->get('status');
					if (($status && $status !== '*')) {
						$builder->where('status', $request->enum('status', UserValidationStatutEnum::class));
					}
				})
				->paginate()
			)->with('departments', Department::query()->orderBy('name')->get())
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get())
			->with('status', UserValidationStatutEnum::cases())
			->with('oldValues', [
				'department' => $request->get('department'),
				'status' => $request->get('status'),
				'impact_family' => $request->get('impact_family'),
			]);

		/*return view('app-users.index')->with('users', User::query()
			->with('images', fn($builder) => $builder->where('type', TypeImageEnum::IMAGE))
			->with('church', fn(BelongsTo $builder) => $builder->with('responsable')->select('id', 'name', 'admin_id'))
			// Applique le scope si l'utilisateur est un super-admin
			->when(request()->user()->role === 'Super-admin', fn(Builder $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class))
			->paginate()
		)->with('departments', Department::query()->orderBy('name')->get())
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get())
			->with('status', UserValidationStatutEnum::cases())
			->with('oldValues', [
				'department' => '*',
				'status' => '*',
				'impact_family' => '*',
			]);*/
	}

	/**
	 * Affiche les détails d'un utilisateur spécifique.
	 *
	 * @param User $user L'utilisateur à afficher.
	 * @return View La vue avec les détails de l'utilisateur.
	 */
	public function show(User $user): View
	{
		// Chargement des relations tout en ignorant le scope global pour l'église
		$scopeCallback = fn(BelongsTo $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class);
		$user->load('images')
			->load('trajets.activity.image')
			->load(['reservations.trajet' => fn(BelongsTo $builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)
				->with(['activity' => $scopeCallback])
			]);

		return view('app-users.show', compact('user'));
	}
}
