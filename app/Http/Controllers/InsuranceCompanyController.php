<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompany;
use Illuminate\View\View;
use Illuminate\Http\Request;

class InsuranceCompanyController extends Controller
{
    public function create(): View
    {
        return view('insurance-companies.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        InsuranceCompany::create($data);
        return redirect()->route('insurance-companies.index')->with('success', 'Assurance ajoutée avec succès.');
    }

    public function edit(InsuranceCompany $insuranceCompany): View
    {
        return view('insurance-companies.edit', compact('insuranceCompany'));
    }

    public function update(Request $request, InsuranceCompany $insuranceCompany)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'contact_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        $insuranceCompany->update($data);
        return redirect()->route('insurance-companies.index')->with('success', 'Assurance modifiée avec succès.');
    }

    public function destroy(InsuranceCompany $insuranceCompany)
    {
        $insuranceCompany->delete();
        return redirect()->route('insurance-companies.index')->with('success', 'Assurance supprimée.');
    }

	public function index(): View
	{
		return view('insurance-companies.index')->with(
			"companies", InsuranceCompany::query()->orderBy('name')->get()
		);
	}

	public function show(InsuranceCompany $insuranceCompany): View
	{
		return view('insurance-companies.show')->with(
			"company", $insuranceCompany
		)->with("vehicles", $insuranceCompany->vehicles()->with(["user", 'assurance'])->paginate(3));
	}
}
