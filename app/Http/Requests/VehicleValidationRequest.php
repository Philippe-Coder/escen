<?php

namespace App\Http\Requests;

use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Models\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleValidationRequest extends FormRequest
{

	public function authorize(): bool
	{
		if (!$isAble = $this->user()->role->isAbove(TypeRoleEnum::ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "tentative de validation des papiers d'un véhicle");
		}

		return $isAble;
	}

	public function rules(): array
	{
		return [
			'decision' => ['required', 'in:1,0'],
			'type' => ['nullable', 'required_if:decision,0', Rule::enum(VehicleValidationStatutEnum::class)],
			'motif' => ['nullable', 'required_if:decision,0', 'string']
		];
	}

	public function messages(): array
	{
		return [
			'decision.in' => __("Une erreur s'est produite. Veuillez rafraîchir la page et réessayez"),
			'required_if' => __("Le motif et le type de décision sont obligatoires dans le cas d'une invalidation")
		];
	}

	protected function passedValidation(): void
	{
		if ($this->boolean("decision")) {
			$this->merge(["motif" => null]);
		}
	}
}
