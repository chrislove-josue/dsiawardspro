<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssistantRequest extends FormRequest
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
        'nom' => ['required', 'string', 'max:150'],
        'profil' => ['required', 'string', 'max:100'],
        'programme_ids' => ['required', 'array', 'min:1'],
        'programme_ids.*' => ['exists:programmes,id'],
        'formule' => ['nullable', 'string', 'max:100'],
        'nom_sponsor' => ['nullable', 'required_if:profil,Sponsor', 'string', 'max:100'],
    ];
}

public function messages(): array
{
    return [
        'nom.required' => 'Le nom est obligatoire.',
        'profil.required' => 'Le profil est obligatoire.',
        'programme_ids.required' => 'Au moins un programme est requis.',
        'programme_ids.array' => 'Les programmes doivent être envoyés sous forme de tableau.',
        'programme_ids.*.exists' => 'Un des programmes sélectionnés n’existe pas.',
        'nom_sponsor.required_if' => 'Le nom du sponsor est obligatoire lorsque le profil est "Sponsor".',
    ];
}

}
