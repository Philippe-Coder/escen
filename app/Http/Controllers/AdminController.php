<?php

namespace App\Http\Controllers;

use App\Enums\TypeRoleEnum;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{

	public function index(): View
	{
		return view('stars.index')->with('stars', Admin::query()
			->withCount('validated')
			->with('department')
			->with('church')
			->when(auth()->user()->role !== TypeRoleEnum::SUPERADMIN, fn($builder) => $builder->where('church_id', auth()->user()->church_id))
			->get()
		);
	}

	public function create(): View
	{
		return view('stars.create')
			->with('star', new Admin())
			->with('departments', Department::all());
	}

	public function store(AdminRequest $request): RedirectResponse
	{
		Admin::query()->create([
			...$request->only([
				'lastname',
				'firstname',
				'email',
				'phone',
				'department_id',
			]),
			'password' => Hash::make('password'),
			'role' => TypeRoleEnum::ADMIN,
			'locale' => ($user = $request->user())->locale,
			'church_id' => $user->church_id
		]);

		// Todo Notifier la star qui vient d'être ajoutée

		return to_route('stars.index')->with('success', __('STAR ajouté avec succès'));
	}

	public function show(Admin $star): View
	{
		return view('stars.show')
			->with('star', $star)
			->with('departments', Department::all());
	}

	public function edit(Admin $star): View
	{
		return view('stars.edit')
			->with('departments', Department::all())
			->with('star', $star);
	}

	public function update(AdminRequest $request, Admin $star): RedirectResponse
	{
		$star->update($request->all());
		return to_route('stars.index')->with('success', 'STAR modifiée avec succès');
	}

	public function destroy(Admin $star): RedirectResponse
	{
		if ($star->validated->isNotEmpty() or $star->leadOf) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		$star->delete();
		return to_route('stars.index')->with('success', __('Compte supprimé avec succès'));
	}
}
