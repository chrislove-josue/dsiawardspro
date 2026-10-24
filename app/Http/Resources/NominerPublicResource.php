<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NominerPublicResource extends JsonResource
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
            'code' => $this->code,
            'soumission_id' => $this->soumission_id,
            'nomPrenom' => $this->soumission?->nomPrenom,
            'titre_projet' => $this->soumission?->titreProjet,
            'categorie_id' => $this->categorie_id,
            'categorie' => $this->categorie?->nom,
            'prix' => $this->categorie?->prix,
            'url_video' => $this->url_video,
            'nombre_vote' => $this->nombre_vote,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
