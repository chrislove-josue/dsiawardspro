<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'transaction_id' => 'required|string|unique:payments,transaction_id',
            'montant' => 'required|numeric',
            'email' => 'required|email',
            'phone' => 'required|string',
            'profil' => 'required|string',
            'formule' => 'required|string',
            'programme_ids' => 'required|array|min:1',
            'programme_ids.*' => 'exists:programmes,id',
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_id.required' => 'L\'identifiant de la transaction est requis.',
            'transaction_id.unique' => 'Cette transaction a déjà été enregistrée.',
            'montant.required' => 'Le montant est requis.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'email.required' => 'L\'email est requis.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'name.required' => 'Le nom est requis.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'formule.required' => 'La formule choisie est requise.',
            'formule.string' => 'La formule choisie doit être une chaîne de caractères.',
            'programme_ids.required' => 'Au moins un programme est requis.',
            'programme_ids.array' => 'Les programmes doivent être envoyés sous forme de tableau.',
            'programme_ids.*.exists' => 'Un des programmes sélectionnés n’existe pas.',
        ];
    }
}
