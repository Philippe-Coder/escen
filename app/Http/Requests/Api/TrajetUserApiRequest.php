<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\DemandeStatutEnum;
use App\Models\Trajet;
use Illuminate\Validation\Rule;

class TrajetUserApiRequest extends ApiRequestDecorator
{
    public static function rules(): array
    {
        return [

            'trajetId' => ['required', 'exists:' . Trajet::class . ',id'],
            'places'=> ['required', 'integer', 'min:1']
        ];
    }

    public static function attributes(): array
    {
        return [
            'trajetId'=> __("le trajet concerné par la réservation"),
            'places'=> __("Le nombres de places")
        ];
    }
}
