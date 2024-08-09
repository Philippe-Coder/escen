<?php

namespace App\Http\Controllers;

use App\Enums\ProgramTypeEnum;
use App\Http\Requests\ProgramRequest;
use App\Models\Church;
use App\Models\Location;
use App\Models\Program;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
	use FileManagementTrait;

	public function index(): View
	{
		return view('programs.index')->with('programs', Program::query()->orderByDesc('id')->get());
	}

	public function create(): View
	{
		return view('programs.create')
			->with('program', new Program())
			->with('defaultChurch', Church::query()->firstWhere('slug', request()->query('church'))?->getAttribute('id'))
			->with('churches', Church::all())
			->with('types', ProgramTypeEnum::cases());
	}

	public function store(ProgramRequest $request): RedirectResponse
	{
		Program::query()->create($request->all());
		return to_route('programs.index')->with('success', __('Programme enregistré avec succès'));
	}

	public function show(Program $program): View
	{
		return view('programs.show', compact('program'));
	}

	public function edit(Program $program): View
	{
		return view('programs.edit')->with('program', $program)
			->with('churches', Church::all())
			->with('types', ProgramTypeEnum::cases());
	}

	public function update(ProgramRequest $request, Program $program): RedirectResponse
	{
		$program->update($request->all());
		return to_route('programs.index')->with('success', __('Programme mis à jour avec succès'));
	}

	public function destroy(Program $program): RedirectResponse
	{

		if ($program->activities->isNotEmpty()) {
			return back()->with('warning', __('Impossible de supprimer cette ressource car l\'existence d\'autres ressources dépendent de son existence'));
		}

		foreach ($program->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		$program->images()->delete();
		$program->delete();
		return to_route('programs.index')->with('success', __('Programme supprimé avec succès'));
	}
}
