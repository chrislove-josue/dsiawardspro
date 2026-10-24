<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgrammeRequest extends FormRequest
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
            'periode' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'statut' => 'required|in:En cours,Effectué,A venir,Archivé',
            'prix_solo' => 'nullable|numeric',
            'prix_couple' => 'nullable|numeric',
            'detail' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ];
    }

    public function messages()
    {
        return [
            'periode.required' => 'La periode est obligatoire.',
            'title.required' => 'Le titre est obligatoire.',
            'statut.required' => 'Le statut est obligatoire.',
            'user_id.exists' => 'L\'utilisateur n\'existe pas.',
            'prix_solo.numeric' => 'Le prix solo doit être un nombre.',
            'prix_couple.numeric' => 'Le prix couple doit être un nombre.',
        ];
    }
}
