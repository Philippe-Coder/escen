<?php

namespace App\Http\Requests;

use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Models\Log;
use Illuminate\Foundation\Http\FormRequest;

class TitleRequest extends FormRequest
{

	public function authorize(): bool
	{
		if (!$can = $this->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de création d'un titre");
		}
		return $can;
	}

	public function rules(): array
	{
		return [
			'name' => ['required', 'string', 'max:255'],
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("L'intitule du titre")
		];
	}
}
