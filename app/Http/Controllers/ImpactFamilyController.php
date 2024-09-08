<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImpactFamilyRequest;
use App\Models\Admin;
use App\Models\ImpactFamily;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ImpactFamilyController extends Controller
{

	public function index(): View
	{
		return view('impact-families.index')
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get());
	}

	public function store(ImpactFamilyRequest $request): RedirectResponse
	{

		ImpactFamily::query()->create([
			...$request->only('name'),
			'location' => Location::firstOrCreate($request->input('location'), $request->input('coordinates'))->getAttribute('id'),
			'admin_id' => $request->input('leader'),
			'church_id' => $request->user()->church_id
		]);

		return to_route('impact-families.index')->with('success', __("Impact Family created successfully"));
	}

	public function create(): View
	{
		return view('impact-families.create')
			->with('impactFamily', new ImpactFamily())
			->with('leaders', Admin::query()
				->where('church_id', request()->user()->church_id)
				->orderBy('lastname')
				->orderBy('firstname')
				->get(['id', 'lastname', 'firstname'])
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'));
	}

	public function show(ImpactFamily $impactFamily): View
	{
		return view('impact-families.show')->with('impactFamily', $impactFamily);
	}

	public function edit(ImpactFamily $impactFamily): View
	{
		return view('impact-families.edit')
			->with('leaders', Admin::query()
				->where('church_id', request()->user()->church_id)
				->orderBy('lastname')
				->orderBy('firstname')
				->get(['id', 'lastname', 'firstname'])
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'))
			->with('impactFamily', $impactFamily);
	}

	public function update(ImpactFamilyRequest $request, ImpactFamily $impactFamily): RedirectResponse
	{
		$impactFamily->update([
			'name' => $request->only('name'),
			'admin_id' => $request->only('leader'),
			'location' => Location::firstOrCreate($request->input('location'), $request->input('coordinates'))->getAttribute('id'),
			'church_id' => $request->user()->church_id,
		]);
		return to_route('impact-families.index')->with('success', __("Impact Family updated successfully"));
	}

	public function destroy(ImpactFamily $impactFamily): RedirectResponse
	{
		if ($impactFamily->userMembers->isNotEmpty() or $impactFamily->adminMembers->isNotEmpty()) {
			return back()->with('error', __('non-deletable-resource'));
		}
		$impactFamily->delete();
		return to_route('impact-families.index')->with('success', __('Impact Family deleted successfully'));
	}
}
