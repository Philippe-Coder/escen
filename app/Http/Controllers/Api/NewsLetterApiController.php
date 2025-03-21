<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\NewsLetterApiRequest;
use App\Mail\NewsLetter\WelcomeMail;
use App\Models\NewsLetterSubscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\{Request, Response};


class NewsLetterApiController extends Controller
{

	public function __invoke(Request $request): Response
	{
		if(($validator = NewsLetterApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		NewsLetterSubscription::query()->create(['email' => $request->input('email')]);

		Mail::to($request->input('email'))->send(new WelcomeMail);

		return __200('Newsletter subscription successful.');
	}
}
