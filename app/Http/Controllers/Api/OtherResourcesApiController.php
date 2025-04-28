<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OtherResourcesResource;
use App\Models\Setting;

class OtherResourcesApiController extends Controller
{
	public function legalNotices(): OtherResourcesResource
	{
		return new OtherResourcesResource(Setting::findByName(Setting::LEGAL_NOTICES));
	}
	
	public function cgu(): OtherResourcesResource
	{
		return new OtherResourcesResource(Setting::findByName(Setting::CGU));
	}
	
	
	public function psc(): OtherResourcesResource
	{
		return new OtherResourcesResource(Setting::findByName(Setting::PSC));
	}
	
	public function privacyPolicy(): OtherResourcesResource
	{
		return new OtherResourcesResource(Setting::findByName(Setting::PRIVACY_POLICY));
	}
}
