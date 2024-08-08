<?php

namespace App\Http\Controllers;

use App\Enums\ProgramTypeEnum;
use App\Http\Requests\ProgramRequest;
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
			->with('types', ProgramTypeEnum::cases());
	}

	public function store(ProgramRequest $request): RedirectResponse
	{
		Program::query()->create($request->all());
		return to_route('programs.index');
	}

	public function show(Program $program): View
	{
		return view('programs.show', compact('program'));
	}

	public function edit(Program $program): View
	{
		return view('programs.edit')->with('program', $program)
			->with('types', ProgramTypeEnum::cases());
	}

	public function update(ProgramRequest $request, Program $program): RedirectResponse
	{
		$program->update($request->all());
		return to_route('programs.index')->with('type', new Program());
	}

	public function destroy(Program $program): RedirectResponse
	{

		if($program->activities->isNotEmpty()) {
			// TODO Notifier l'utilisateur qu'il ne peut pas supprimer l'activité
		}

		foreach ($program->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		$program->images()->delete();
		$program->delete();
		return to_route('programs.create')->with('type', new Program());
	}
}
