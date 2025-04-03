<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Enums\ProgramTypeEnum;
use App\Http\Requests\ProgramRequest;
use App\Models\{Church, Log, Program, Room};
use App\Traits\File\FileManagementTrait;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur responsable de la gestion des programmes.
 */
class ProgramController extends Controller
{
	use FileManagementTrait;

	/**
	 * Affiche la liste des programmes.
	 *
	 * @return View La vue affichant la liste des programmes.
	 */
	public function index(): View
	{
		return view('programs.index')->with('programs', Program::query()
			->orderByDesc('name')
			->get()
		);
	}

	/**
	 * Enregistre un nouveau programme.
	 *
	 * @param ProgramRequest $request La requête contenant les données de validation.
	 * @return RedirectResponse Redirection vers la liste des programmes après enregistrement.
	 */
	public function store(ProgramRequest $request): RedirectResponse
	{
		Program::query()->create([
			...$request->except('room'),
			"room_id" => $request->input('room') ? Room::firstOrCreate($request->input("room"))->id : null
		]);

		Log::create(LogActionTypeEnum::CREATE, "Ajout de programme", $request->input("name"));
		return to_route('programs.index')->with('success', __('Programme enregistré avec succès'));
	}

	/**
	 * Affiche le formulaire pour créer un nouveau programme.
	 *
	 * @return View La vue du formulaire de création.
	 */
	public function create(): View
	{
		try {
			$this->authorize('create', Program::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::OTHERS, "Tentative de création d'un programme");
			abort(403);
		}
		return view('programs.create')
			->with('program', new Program())
			->with('rooms', Room::query()->pluck("name"))
			->with('defaultChurch', Church::query()->firstWhere('slug', request()->query('church'))?->getAttribute('id'))
			->with('oldData', Program::query()->select('name', 'theme')->get())
			->with('types', ProgramTypeEnum::cases());
	}

	/**
	 * Affiche les détails d'un programme spécifique.
	 *
	 * @param Program $program Le programme à afficher.
	 * @return View La vue détaillant le programme.
	 */
	public function show(Program $program): View
	{
		$program->load(['activities' => fn(HasMany $builder) => $builder
			->with('location')
//			->withCount('trajets')
			->orderByDesc('date')
			->whereYear('date', now()->year)
		]);

		$program->setAttribute('months', $program->activities
			->each(fn($activity) => $activity->month = $activity
				->date->translatedformat('F Y')
			)
			->groupBy('month')
		);

		return view('programs.show', compact('program'));
	}

	/**
	 * Affiche le formulaire de modification d'un programme.
	 *
	 * @param Program $program Le programme à modifier.
	 * @return View La vue du formulaire de modification.
	 */
	public function edit(Program $program): View
	{
		try {
			$this->authorize('update', $program);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::OTHERS, "Tentative de modification d'un programme");
			abort(403);
		}
		return view('programs.edit')->with('program', $program)
			->with('oldData', Program::query()->select('name', 'theme')->get())
			->with('rooms', Room::query()->pluck("name"))
			->with('churches', Church::all())
			->with('types', ProgramTypeEnum::cases());
	}

	/**
	 * Met à jour un programme existant avec les données fournies.
	 *
	 * @param ProgramRequest $request La requête contenant les nouvelles données.
	 * @param Program $program Le programme à mettre à jour.
	 * @return RedirectResponse Redirection vers la liste des programmes après mise à jour.
	 */
	public function update(ProgramRequest $request, Program $program): RedirectResponse
	{
		try {
			$this->authorize('update', $program);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::OTHERS, "Tentative de modification d'un programme");
			abort(403);
		}

		$program->update([
			...$request->except('room'),
			"room_id" => $request->input('room') ? Room::firstOrCreate($request->input("room"))->id : null
		]);

		Log::create(LogActionTypeEnum::UPDATE, 'Mise à jour de programme', $request->input('name'));

		return to_route('programs.index')->with('success', __('Programme mis à jour avec succès'));
	}

	/**
	 * Supprime un programme, ainsi que ses images associées.
	 *
	 * @param Program $program Le programme à supprimer.
	 * @return RedirectResponse Redirection vers la liste des programmes après suppression.
	 */
	public function destroy(Program $program): RedirectResponse
	{
		try {
			$this->authorize('delete', $program);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::OTHERS, "Tentative de suppression d'un programme");
			abort(403);
		}
		// Vérifier si le programme a des activités associées
		if ($program->activities()->exists()) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		// Supprimer toutes les images associées au programme
		foreach ($program->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		// Supprimer les relations d'images et ensuite le programme
		$program->images()->delete();

		Log::create(LogActionTypeEnum::DELETE, "Suppression de programme", $program->name);

		$program->delete();
		return to_route('programs.index')->with('success', __('Programme supprimé avec succès'));
	}
}
