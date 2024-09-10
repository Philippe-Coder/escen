<?php

namespace App\Http\Controllers;

use App\Enums\ProgramTypeEnum;
use App\Http\Requests\ProgramRequest;
use App\Models\{Church, Program};
use App\Traits\File\FileManagementTrait;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
	use FileManagementTrait;

	public function index(): View
	{
		return view('programs.index')->with('programs', Program::query()
			->withCount('activities')
			->orderByDesc('name')
			->get()
		);
	}

	public function store(ProgramRequest $request): RedirectResponse
	{
		Program::query()->create($request->all());
		return to_route('programs.index')->with('success', __('Programme enregistré avec succès'));
	}

	public function create(): View
	{
		return view('programs.create')
			->with('program', new Program())
			->with('defaultChurch', Church::query()->firstWhere('slug', request()->query('church'))?->getAttribute('id'))
			->with('oldData', Program::query()->select('name', 'theme')->get())
			->with('types', ProgramTypeEnum::cases());
	}

	public function show(Program $program): View
	{
		$program->load(['activities' => fn(HasMany $builder) => $builder
			->with('location')
			->withCount('trajets')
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

	public function edit(Program $program): View
	{
		return view('programs.edit')->with('program', $program)
			->with('oldData', Program::query()->select('name', 'theme')->get())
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
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		foreach ($program->images as $image) {
			$this->deleteFile($image->getAttribute('image_path'));
		}

		$program->images()->delete();
		$program->delete();
		return to_route('programs.index')->with('success', __('Programme supprimé avec succès'));
	}
}
