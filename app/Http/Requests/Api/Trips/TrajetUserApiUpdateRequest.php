<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Enums\DemandeStatutEnum;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrajetUserApiUpdateRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'status' => ['required', Rule::enum(DemandeStatutEnum::class)],
			'reason' => ['nullable'],
			'initiatorIv' => ['required'],
			'initiatorEncryptedAesKey' => ['required'],
			'initiatorEncryptedPrivateKey' => ['required'],
			'appliquantIv' => ['required'],
			'appliquantEncryptedPrivateKey' => ['required'],
			'appliquantEncryptedAesKey' => ['required'],
		];
	}

	public static function attributes(): array
	{
		$missingData = __("Certaines données pour la sécurisation de vos données sont manquantes");
		return [
			'status' => __("Votre décision"),
			'reason' => __("Le motif de votre rejet"),
			'initiatorIv' => $missingData,
			'initiatorEncryptedAesKey' => $missingData,
			'initiatorEncryptedPrivateKey' => $missingData,
			'appliquantIv' => $missingData,
			'appliquantEncryptedPrivateKey' => $missingData,
			'appliquantEncryptedAesKey' => $missingData,
		];
	}

	public static function passedValidation(Request $request): void
	{
		if ($request->enum('status', DemandeStatutEnum::class) === DemandeStatutEnum::PENDING)
			abort(422, __("Veuillez appliquer une décision valide"));
	}
}
