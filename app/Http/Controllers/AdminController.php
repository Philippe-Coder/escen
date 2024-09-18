<?php

namespace App\Http\Controllers;

use App\Enums\TypeRoleEnum;
use App\Http\Requests\AdminRequest;
use App\Mail\AdminCreateMail;
use App\Models\{Admin, Department, ImpactFamily, Title};
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\{Hash, Mail};
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{

	public function index(): View
	{
		return view('stars.index')->with('stars', Admin::query()
			->withCount('validated')
			->with('department')
			->with('church')
			->when(($user = request()->user())->role !== TypeRoleEnum::SUPERADMIN, fn($builder) => $builder->where('church_id', $user->church_id))
			->get()
		);
	}

	public function store(AdminRequest $request): RedirectResponse
	{
		$request->collect('titles')->dd();
		/**
		 * @var Admin $admin
		 */
		$admin = Admin::query()->create([
			...$request->only([
				'lastname',
				'firstname',
				'email',
				'phone',
				'department_id',
			]),
			'password' => Hash::make($password = Str::random(8)),
			'role' => TypeRoleEnum::ADMIN,
			'locale' => ($user = $request->user())->locale,
			'church_id' => $user->church_id
		]);

		Mail::to($admin)->send(new AdminCreateMail(
			$admin->getAttribute('locale'),
			$admin->getFullName(),
			$admin->getAttribute('email'),
			$password
		));

		return to_route('stars.index')->with('success', __('STAR ajouté avec succès'));
	}

	public function create(): View
	{
		return view('stars.create')
			->with('star', new Admin())
			->with('departments', Department::all())
			->with('titles', Title::all())
			->with('impactFamilies', ImpactFamily::all());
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
			->with('impactFamilies', ImpactFamily::all())
			->with('titles', Title::all())
			->with('star', $star);
	}

	public function update(AdminRequest $request, Admin $star): RedirectResponse
	{
		$star->titles()->sync($request->collect('titles'));

		$star->update($request->except('_token', 'titles'));

		return to_route('stars.index')->with('success', 'STAR modifiée avec succès');
	}

	public function destroy(Admin $star): RedirectResponse
	{
		if ($star->validated->isNotEmpty() or $star->administeredDepartment) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		$star->titles()->detach();

		$star->delete();
		return to_route('stars.index')->with('success', __('Compte supprimé avec succès'));
	}
}
