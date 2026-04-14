<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParcelRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            // Section A — Colis
            'destination_agency_id' => ['required', 'exists:agencies,id'],
            'type'                  => ['required', 'in:valise,enveloppe,carton'],
            'quantity'              => ['required', 'integer', 'min:1', 'max:99'],
            'weight'                => ['nullable', 'numeric', 'min:0.1'],

            // Section B — Expéditeur
            'sender_name'           => ['required', 'string', 'max:255'],
            'sender_phone'          => ['required', 'string', 'max:20'],
            'sender_id_type'        => ['nullable', 'string', 'max:50'],
            'sender_id_number'      => ['nullable', 'string', 'max:50'],

            // Section C — Destinataire
            'recipient_name'        => ['required', 'string', 'max:255'],
            'recipient_phone'       => ['required', 'string', 'max:20'],
            'recipient_address'     => ['nullable', 'string', 'max:500'],
            'recipient_email'       => ['nullable', 'email', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'destination_agency_id.required' => "L'agence de destination est obligatoire.",
            'destination_agency_id.exists'   => "Cette agence de destination n'existe pas.",
            'type.required'                  => 'Le type de colis est obligatoire.',
            'type.in'                        => 'Le type doit être : valise, enveloppe ou carton.',
            'quantity.required'              => 'La quantité est obligatoire.',
            'sender_name.required'           => "Le nom de l'expéditeur est obligatoire.",
            'sender_phone.required'          => "Le téléphone de l'expéditeur est obligatoire.",
            'recipient_name.required'        => 'Le nom du destinataire est obligatoire.',
            'recipient_phone.required'       => 'Le téléphone du destinataire est obligatoire.',
        ];
    }
}