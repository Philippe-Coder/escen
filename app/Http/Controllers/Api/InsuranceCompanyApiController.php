<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InsuranceCompanyResource;
use App\Models\InsuranceCompany;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InsuranceCompanyApiController extends Controller
{
	public function __invoke(): AnonymousResourceCollection
	{
		return InsuranceCompanyResource::collection(InsuranceCompany::query()->orderBy('name')->get());
	}
}
