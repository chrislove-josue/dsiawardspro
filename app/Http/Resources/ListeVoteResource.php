<?php

namespace App\Http\Resources;

use App\Models\Soumission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListeVoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $nominee = $this->nominee;
        $soumission = $nominee ? \App\Models\Soumission::find($nominee->soumission_id) : null;

        return [
            'id' => $this->id,
            'nominee_id' => $this->nominee_id,
            'phone' => $this->phone,
            'montant' => $this->montant,
            'type' => $this->type,
            'nombre' => $this->nombre,
            'statut' => $this->statut,
            'ip_address' => $this->ip_address,
            'browser_id' => $this->browser_id,
            'transaction_id' => $this->transaction_id,
            'created_at' => $this->created_at->format('d-m-Y H:i:s'),
            'updated_at' => $this->updated_at->format('d-m-Y H:i:s'),
            'nominee' => $nominee,
            'nomPrenom' => $soumission ? $soumission->nomPrenom : null,
        ];
    }
}
