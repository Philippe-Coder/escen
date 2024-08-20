<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TrajetUserApiRequest;
use App\Http\Requests\TrajetUserRequest;
use App\Http\Resources\TrajetResource;
use App\Http\Resources\TrajetUserResource;
use App\Models\TrajetUser;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Throwable;

class TrajetUserApiController extends Controller
{
    public function store(Request $request): Response|TrajetUserResource
    {
       setAppLocale();
       if (($validator = TrajetUserApiRequest::validate())->fails()) {
        return __422($validator->errors()->first());
       }

       try {

        $trajetUser = TrajetUser::query()->create([
            'user_id' => auth()->id(),
            'trajet_id' => $request->input('trajetId'),
            'status' => DemandeStatutEnum::PENDING
        ]);
    } catch (Throwable $exception) {
        return __500($exception->getMessage());
    }
    return new TrajetUserResource($trajetUser);
    }
}
