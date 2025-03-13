<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FaqApiController extends Controller
{
	public function __invoke(): AnonymousResourceCollection
	{
		return FaqResource::collection(Faq::query()->where('is_active', true)->get());
	}
}
