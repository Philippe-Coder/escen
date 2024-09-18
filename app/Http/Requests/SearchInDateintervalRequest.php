<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchInDateintervalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           'start'=> ['required','date'],
           'end'=> ['required', 'date'],
           'direction'=> ['required']
        ];
    }
}
