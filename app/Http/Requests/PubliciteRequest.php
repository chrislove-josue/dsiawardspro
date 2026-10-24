<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PubliciteRequest extends FormRequest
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
            'titre' => ['required'],
            'type' => ['required', 'in:Image,Video'],
            'emplacement' => ['required', 'in:HautFAQ,HautListePrix,Footer,Banniere'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            //'statut' => ['required', 'in:Activé,Désactivé'],
           // 'url' => ['nullable', 'url'],
            'url_redirect' => ['nullable', 'url'],
            'image' => ['required_if:type,Image', 'file', 'mimes:jpeg,png,jpg,gif', 'max:6048'],
            'video' => ['required_if:type,Video', 'file', 'mimes:mp4,avi,mov', 'max:10240'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages()
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'type.required' => 'Le type est obligatoire.',
            'type.in' => 'Le type doit être Image ou Video.',
            'emplacement.required' => 'L\'emplacement est obligatoire.',
            'emplacement.in' => 'L\'emplacement doit être HautFAQ, HautListePrix, Footer ou Banniere.',
            'date_debut.date' => 'La date de début doit être une date valide.',
            'date_fin.date' => 'La date de fin doit être une date valide.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
            //'statut.required' => 'Le statut est obligatoire.',
            //'statut.in' => 'Le statut doit être Activé ou Désactivé.',
            'url.url' => 'L\'URL doit être une URL valide.',
            'url_redirect.url' => 'L\'URL de redirection doit être une URL valide.',
            'image.required_if' => 'L\'image est obligatoire lorsque le type est Image.',
            'image.file' => 'L\'image doit être un fichier valide.',
            'image.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'image.max' => 'L\'image ne doit pas dépasser 6 Mo.',
            'video.required_if' => 'La vidéo est obligatoire lorsque le type est Video.',
            'video.file' => 'La vidéo doit être un fichier valide.',
            'video.mimes' => 'La vidéo doit être au format mp4, avi ou mov.',
            'video.max' => 'La vidéo ne doit pas dépasser 10 Mo.',
        ];
    }
}
