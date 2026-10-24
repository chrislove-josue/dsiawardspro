<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategorieRequest extends FormRequest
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
            'nom' => ['required', 'string'],
            'prix' => ['nullable'],
            'statut' => 'required|in:Actif,Inactif',

        ];


    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire.',
            'statut.required' => 'Le statut est obligatoire.',
            
        ];
    }
}
