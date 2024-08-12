<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class UserApiController extends Controller
{

	public function register(Request $request)
	{
		App::setLocale($request->input('locale', 'fr'));

		$validator = validator($request->all(), [
			'last_name' => ['required'],
			'first_name' => ['required']
		]);


		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		$request->dd();
	}
}
