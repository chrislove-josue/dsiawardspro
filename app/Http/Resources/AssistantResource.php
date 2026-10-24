<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssistantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'profil' => $this->profil,
            'nom_sponsor' => $this->nom_sponsor,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'edition' => $this->edition,
            'programmes' => $this->programmes->pluck('title'),
            'formule' => $this->formule,
            'statut' => $this->statut,
            'payment' => $this->payment ? $this->payment : null,
            'created_at' => $this->created_at->format('d-m-Y H:i:s'),
            'updated_at' => $this->updated_at->format('d-m-Y H:i:s'),
        ];
    }
}
