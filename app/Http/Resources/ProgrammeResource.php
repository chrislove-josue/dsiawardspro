<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgrammeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'periode' => $this->periode,
            'title'   => $this->title,
            'statut'  => $this->statut,
            'prix_solo' => $this->prix_solo,
            'prix_couple' => $this->prix_couple,
            'detail' => $this->detail,
            'afficher_sur' => $this->afficher_sur,
            'created_at' => $this->created_at->format('d/m/Y H:i'),
            'updated_at' => $this->updated_at->format('d/m/Y H:i'),
            // 'user' => new UserResource($this->whenLoaded('user')),
            'user_id' => $this->id_user,
            'name_user' => $this->user->name ?? 'Utilisateur supprimé',
        ];
    }
}
