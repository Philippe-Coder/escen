<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgramRequest;
use App\Models\ProgramType;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramTypeController extends Controller
{
	use FileManagementTrait;

	public function index(): View
	{
		return view('programs-type.index')->with('programTypes', ProgramType::query()->orderByDesc('id')->get());
	}

	public function create(): View
	{
		return view('programs-type.create')->with('programType', new ProgramType());
	}

	public function store(ProgramRequest $request): RedirectResponse
	{
		ProgramType::query()->create($request->all());
		return to_route('programs-type.index');
	}

	public function show(ProgramType $programType): View
	{
		return view('programs-type.show', compact('programType'));
	}

	public function edit(ProgramType $programType): View
	{
		return view('programs-type.edit')->with('type', $programType);
	}

	public function update(ProgramRequest $request, ProgramType $programType): RedirectResponse
	{
		$programType->update($request->all());
		return to_route('programs-type.create')->with('type', new ProgramType());
	}

	public function destroy(ProgramType $programType): RedirectResponse
	{
		foreach ($programType->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		$programType->images()->delete();
		$programType->delete();
		return to_route('programs-type.create')->with('type', new ProgramType());
	}
}
