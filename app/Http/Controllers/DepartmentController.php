<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DepartmentController extends Controller
{

	public function index(): View
	{
		return view('departments.index')->with('departments', Department::all());
	}

	public function create(): View
	{
		return view('departments.create')
			->with('department', new Department())
			->with('responsables', User::all());
	}

	public function store(DepartmentRequest $request): RedirectResponse
	{
		Department::query()->create([
			...$request->only('name', 'user_id'),
			'church_id' => 1
		]);
		return to_route('departments.index')->with('success', __('Département ajouté avec succès'));
	}

	public function show(Department $department): View
	{
		return view('departments.show')->with('department', $department);
	}

	public function edit(Department $department): View
	{
		return view('departments.edit')
			->with('department', $department)
			->with('responsables', User::all());
	}

	public function update(DepartmentRequest $request, Department $department): RedirectResponse
	{
		$department->update($request->all());
		return to_route('departments.index')->with('success', __('Département modifié avec succès'));
	}

	public function destroy(Department $department): RedirectResponse
	{
		//		if ($department->stars->isNotEmpty()) {
		//			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		//		}

		$department->delete();
		return to_route('departments.index')->with('success', __('Département supprimé avec succès'));
	}
}
