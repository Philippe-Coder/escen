<?php

namespace App\Http\Requests;

use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Models\Log;
use Illuminate\Foundation\Http\FormRequest;

class PrivacyPolicyRequest extends FormRequest
{

	public function authorize(): bool
	{
		if (!$isAuthorized = $this->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative d'édition de la politique de confidentialité");
		}
		return $isAuthorized;
	}

	public function rules(): array
	{
		return [
			'privacy_policy' => ['required', 'string']
		];
	}

	public function attributes(): array
	{
		return [
			'privacy_policy' => __('La politique de confidentialité')
		];
	}
}
