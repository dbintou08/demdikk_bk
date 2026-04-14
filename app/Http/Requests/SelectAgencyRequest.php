<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectAgencyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'agency_id' => ['required', 'exists:agencies,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'agency_id.required' => "L'agence est obligatoire.",
            'agency_id.exists'   => "Cette agence n'existe pas.",
        ];
    }
}