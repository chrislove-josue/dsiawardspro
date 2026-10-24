<?php

namespace App\Services;

use App\Models\Statistique;
use Illuminate\Support\Facades\DB;

class StatistiqueService
{
      public function incrementParticipants()
    {
        Statistique::where('key', 'nombre_participant')->increment('value');
    }

    public function addMontant($montant)
    {
        Statistique::where('key', 'montant_total_participation')->increment('value', $montant);
    }

    public function incrementGratuitOuPayant($montant)
    {
        $key = $montant == 0 ? 'inscription_gratuite' : 'inscription_payante';
        Statistique::where('key', $key)->increment('value');
    }

    public function updateAllStats($participant)
    {
        $this->incrementParticipants();
        $this->addMontant($participant->montant);
        $this->incrementGratuitOuPayant($participant->montant);
    }

    public function getStatistiques()
    {
        return Statistique::all()->pluck('value', 'key', 'description', 'unite')->toArray();
    }
}
