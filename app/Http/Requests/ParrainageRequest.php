<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParrainageRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'entreprise' => ['required', 'string', 'max:255'],
            'numero' => ['required', 'string', 'max:255'],
        ];


    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'entreprise.required' => 'L\'entreprise est obligatoire.',
            'numero.required' => 'Le numéro est obligatoire.',
        ];
    }
}
