<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SoumissionRequest extends FormRequest
{
    public function authorize()
    {
        // Autorise la requête (mettre true si pas de contrôle d'accès ici)
        return true;
    }

    public function rules()
    {
        // Déterminer la famille de la catégorie
        $categorie = $this->input('categorie');
        $projetsAboutis = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique'
        ];
        
        $isProjetAbouti = in_array($categorie, $projetsAboutis);

        $rules = [
            'nomPrenom' => ['required', 'string', 'max:255'],
            'dateNaissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', 'in:masculin,feminin'],
            'etatCivil' => ['required', 'in:celibataire,marie'],
            'nationalite' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:soumissions,email'],
            'ville' => ['required', 'string', 'max:100'],
            'pays' => ['required', 'string', 'max:100'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // max 2MB

            'secteur' => ['required', 'string', 'max:255'],
            'profession' => ['required', 'string', 'max:255'],
            'categorie' => ['required', 'string', 'max:255'],

            'titreProjet' => ['required', 'string', 'max:255'],
            'lieuProjet' => ['required', 'string', 'max:255'],
            'dateDebut' => ['required', 'date'],
            'dateFin' => ['required', 'date', 'after_or_equal:dateDebut'],
            'impact' => ['nullable', 'string'],
            'beneficiaires' => ['nullable', 'string'],
            'resultats' => ['required', 'string'],
            'indicateurs' => ['nullable', 'string'],

            'presentation' => ['required', 'string'],
            'partenaires' => ['nullable', 'string'],
            'etapes' => ['nullable', 'string'],
            'fichiersProjet' => ['required', 'array', 'max:5'], // max 5 fichiers
            'fichiersProjet.*' => ['file', 'max:10240', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,png,jpg,jpeg'], // 10 Mo par fichier
        ];

        // Les champs site web et vidéo sont obligatoires seulement pour les projets aboutis
        if ($isProjetAbouti) {
            $rules['lienSiteWeb'] = ['required', 'url', 'max:2048'];
            $rules['lienVideoDemo'] = ['required', 'url', 'max:2048'];
        } else {
            $rules['lienSiteWeb'] = ['nullable', 'url', 'max:2048'];
            $rules['lienVideoDemo'] = ['nullable', 'url', 'max:2048'];
        }

        return $rules;
    }
public function messages()
{
    return [
        // Nom et prénom
        'nomPrenom.required' => 'Le nom et prénom sont obligatoires.',
        'nomPrenom.string' => 'Le nom et prénom doivent être une chaîne de caractères.',
        'nomPrenom.max' => 'Le nom et prénom ne doivent pas dépasser 255 caractères.',

        // Date de naissance
        'dateNaissance.required' => 'La date de naissance est obligatoire.',
        'dateNaissance.date' => 'La date de naissance doit être une date valide.',
        'dateNaissance.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',

        // Sexe
        'sexe.required' => 'Le sexe est obligatoire.',
        'sexe.in' => 'Le sexe doit être soit masculin soit féminin.',

        // État civil
        'etatCivil.required' => 'L\'état civil est obligatoire.',
        'etatCivil.in' => 'L\'état civil doit être célibataire ou marié.',

        // Nationalité
        'nationalite.required' => 'La nationalité est obligatoire.',
        'nationalite.string' => 'La nationalité doit être une chaîne de caractères.',
        'nationalite.max' => 'La nationalité ne doit pas dépasser 100 caractères.',

        // Email
        'email.required' => 'L\'adresse e-mail est obligatoire.',
        'email.email' => 'L\'adresse e-mail doit être valide.',
        'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        'email.max' => 'L\'adresse e-mail ne doit pas dépasser 255 caractères.',

        // Ville et pays
        'ville.required' => 'La ville est obligatoire.',
        'ville.string' => 'La ville doit être une chaîne de caractères.',
        'ville.max' => 'La ville ne doit pas dépasser 100 caractères.',

        'pays.required' => 'Le pays est obligatoire.',
        'pays.string' => 'Le pays doit être une chaîne de caractères.',
        'pays.max' => 'Le pays ne doit pas dépasser 100 caractères.',

        // Photo
        'photo.required' => 'La photo est obligatoire.',
        'photo.image' => 'La photo doit être une image (jpg, png, etc.).',
        'photo.mimes' => 'La photo doit être au format JPG, PNG ou WEBP.',
        'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',

        // Secteur, profession, catégorie
        'secteur.required' => 'Le secteur est obligatoire.',
        'secteur.string' => 'Le secteur doit être une chaîne de caractères.',
        'secteur.max' => 'Le secteur ne doit pas dépasser 255 caractères.',

        'profession.required' => 'La profession est obligatoire.',
        'profession.string' => 'La profession doit être une chaîne de caractères.',
        'profession.max' => 'La profession ne doit pas dépasser 255 caractères.',

        'categorie.required' => 'La catégorie est obligatoire.',
        'categorie.string' => 'La catégorie doit être une chaîne de caractères.',
        'categorie.max' => 'La catégorie ne doit pas dépasser 255 caractères.',

        // Projet
        'titreProjet.required' => 'Le titre du projet est obligatoire.',
        'titreProjet.string' => 'Le titre du projet doit être une chaîne de caractères.',
        'titreProjet.max' => 'Le titre du projet ne doit pas dépasser 255 caractères.',

        'lieuProjet.required' => 'Le lieu du projet est obligatoire.',
        'lieuProjet.string' => 'Le lieu du projet doit être une chaîne de caractères.',
        'lieuProjet.max' => 'Le lieu du projet ne doit pas dépasser 255 caractères.',

        'dateDebut.required' => 'La date de début est obligatoire.',
        'dateDebut.date' => 'La date de début doit être une date valide.',

        'dateFin.required' => 'La date de fin est obligatoire.',
        'dateFin.date' => 'La date de fin doit être une date valide.',
        'dateFin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',

        'impact.string' => 'L\'impact doit être une chaîne de caractères.',

        'beneficiaires.string' => 'Les bénéficiaires doivent être une chaîne de caractères.',

        'resultats.required' => 'Les résultats sont obligatoires.',
        'resultats.string' => 'Les résultats doivent être une chaîne de caractères.',

        'indicateurs.string' => 'Les indicateurs doivent être une chaîne de caractères.',

        'presentation.required' => 'La présentation est obligatoire.',
        'presentation.string' => 'La présentation doit être une chaîne de caractères.',

        'partenaires.string' => 'Les partenaires doivent être une chaîne de caractères.',
        'etapes.string' => 'Les étapes doivent être une chaîne de caractères.',

        // Fichiers projet
        'fichiersProjet.required' => 'Au moins un fichier du projet est obligatoire.',
        'fichiersProjet.array' => 'Les fichiers du projet doivent être un tableau.',
        'fichiersProjet.max' => 'Maximum 5 fichiers autorisés.',
        'fichiersProjet.*.file' => 'Chaque fichier doit être un fichier valide.',
        'fichiersProjet.*.max' => 'Chaque fichier ne doit pas dépasser 10 Mo.',
        'fichiersProjet.*.mimes' => 'Chaque fichier du projet doit être au format PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, PNG, JPG ou JPEG.',
        'lienSiteWeb.required' => 'Le lien du site web est obligatoire.',
        'lienSiteWeb.url' => 'Le lien du site web doit être une URL valide.',
        'lienSiteWeb.max' => 'Le lien du site web ne doit pas dépasser 2048 caractères.',
        'lienVideoDemo.required' => 'Le lien de la vidéo de démonstration est obligatoire.',
        'lienVideoDemo.url' => 'Le lien de la vidéo de démonstration doit être une URL valide.',
        'lienVideoDemo.max' => 'Le lien de la vidéo de démonstration ne doit pas dépasser 2048 caractères.',
    ];
}


}
