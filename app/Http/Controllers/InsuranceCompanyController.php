<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompany;
use Illuminate\View\View;

class InsuranceCompanyController extends Controller
{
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
