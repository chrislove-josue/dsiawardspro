<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ApplicationAnalysis;

class Soumission extends Model
{
    use HasFactory;

    protected $table = 'soumissions'; // Nom de la table (comme dans la migration)

    protected $fillable = [
        'user_id',
        'nomPrenom',
        'dateNaissance',
        'sexe',
        'etatCivil',
        'nationalite',
        'email',
        'ville',
        'pays',
        'photo',
        'secteur',
        'profession',
        'categorie',
        'titreProjet',
        'lieuProjet',
        'dateDebut',
        'dateFin',
        'impact',
        'beneficiaires',
        'resultats',
        'indicateurs',
        'presentation',
        'partenaires',
        'etapes',
        'fichierProjet',
        'lienSiteWeb',
        'lienVideoDemo',
        'nomination_decision',
        'statut',
    ];

    public function nominees()
    {
        return $this->hasMany(nominee::class, 'soumission_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evaluations()
    {
        return $this->hasMany(SoumissionEvaluation::class);
    }

    public function prescreeningEvaluations()
    {
        return $this->hasMany(SoumissionPrescreeningEvaluation::class);
    }

    public function analyses()
    {
        return $this->hasMany(ApplicationAnalysis::class);
    }

    public function latestAnalysis()
    {
        return $this->hasOne(ApplicationAnalysis::class)->latestOfMany();
    }

    // Accessor pour récupérer les fichiers projet sous forme de tableau
    public function getFichiersProjetAttribute($value)
    {
        if (!$value) return [];
        return explode(',', $value);
    }

    // Mutator pour stocker les fichiers projet
    public function setFichierProjetAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['fichierProjet'] = implode(',', $value);
        } else {
            $this->attributes['fichierProjet'] = $value;
        }
    }
}
