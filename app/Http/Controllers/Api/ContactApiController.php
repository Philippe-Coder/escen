<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\ContactMessageApiRequest;
use App\Models\ContactMessage;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContactApiController extends Controller
{
	public function __invoke(Request $request): Response|JsonResponse|ResponseFactory
	{
		if (($validator = ContactMessageApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		ContactMessage::query()->create($request->all());

		return response()->json([
			'message' => __('Votre message a bien été enregistré. Nous vous contacterons bientôt.'),
			'status' => 'success',
		], 201);
	}
}
