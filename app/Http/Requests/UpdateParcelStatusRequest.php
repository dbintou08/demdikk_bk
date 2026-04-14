<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParcelStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'tracking_number' => ['required', 'string', 'exists:parcels,tracking_number'],
            'note'            => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'tracking_number.required' => 'Le numéro de suivi est obligatoire.',
            'tracking_number.exists'   => 'Aucun colis trouvé avec ce numéro de suivi.',
        ];
    }
}