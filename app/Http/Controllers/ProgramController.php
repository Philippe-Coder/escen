<?php

namespace App\Http\Controllers;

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
		return view('programs.create')->with('program', new Program());
	}

	public function store(ProgramRequest $request): RedirectResponse
	{
		Program::query()->create($request->all());
		return to_route('programs.index');
	}

	public function show(Program $programType): View
	{
		return view('programs.show', compact('programType'));
	}

	public function edit(Program $programType): View
	{
		return view('programs.edit')->with('type', $programType);
	}

	public function update(ProgramRequest $request, Program $programType): RedirectResponse
	{
		$programType->update($request->all());
		return to_route('programs.create')->with('type', new Program());
	}

	public function destroy(Program $programType): RedirectResponse
	{
		foreach ($programType->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		$programType->images()->delete();
		$programType->delete();
		return to_route('programs.create')->with('type', new Program());
	}
}
