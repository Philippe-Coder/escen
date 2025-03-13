<?php

namespace App\Http\Controllers;

use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class FaqController extends Controller
{
	public function index(): View
	{
		return view('faqs.index')->with('faqs', Faq::all());
	}

	public function edit(): View
	{
		return view('faqs.edit')
			->with('faq', Faq::query()->findOrNew(request()->route()->parameter('faq')))
			->with('nextOrder', ((int)Faq::query()->max('order')) + 1)
			->with("categories", Faq::query()->pluck("category")->unique()->toArray());
	}

	public function store(FaqRequest $request): RedirectResponse
	{
		Faq::query()->updateOrCreate([
			'id' => $request->route()->parameter('faq')
		], [
			...$request->all()
		]);
		return to_route('faqs.index')->with('success', __('FAQ enregistrée avec succès'));
	}

	public function show(Faq $faq): View
	{
		return view('faqs.show')->with("faq", $faq);
	}

	public function updateStatus(Faq $faq): Response
	{
		$faq->update(['is_active' => $is_active = !$faq->is_active]);

		return __200(data: [
			'id' => $faq->id,
			'is_active' => $is_active,
			'status' => $is_active ? __('Actif') : __('Inactif')
		]);
	}

	public function update(FaqRequest $request, Faq $faq): RedirectResponse
	{
		$faq->update($request->validated());
		return to_route('faqs.index')->with('success', __("FAQ mise à jour avec succès"));
	}

	public function updateOrder(Request $request): Response
	{
		$faqs = $request->collect("faqs");

		foreach ($faqs as $faq) {
			Faq::query()->where('id', $faq['id'])->update(['order' => (int)$faq['order']]);
		}

		return __200(__("Ordre mis à jour"));
	}

	public function destroy(Faq $faq): RedirectResponse
	{
		$faq->delete();
		return back()->with('success', __('FAQ supprimée avec succès.'));
	}
}
