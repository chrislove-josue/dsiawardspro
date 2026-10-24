<?php

namespace App\Http\Resources;

use App\Models\categorie;
use App\Models\Soumission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NominerResource extends JsonResource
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
            'url_video' => $this->url_video,
            'nombre_vote' => $this->nombre_vote,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
