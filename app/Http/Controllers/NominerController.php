<?php

namespace App\Http\Controllers;

use App\Http\Resources\NominerPublicResource;
use App\Http\Resources\NominerResource;
use App\Models\nominee;
use App\Models\Soumission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NominerController extends Controller
{

    public function listNominersAdmin()
    {
        $nominers = nominee::with(['soumission', 'categorie'])->get();
        return response()->json(
            [
            'nominers' => NominerResource::collection($nominers),
        ], 200);
    }
     public function listNominersPublic()
    {
        $nominers = nominee::with(['soumission', 'categorie'])->get();
        return response()->json(
            [
            'nominers' => NominerPublicResource::collection($nominers),
        ], 200);
    }


    public function storeNominer(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'soumission_id' => 'required|integer|exists:soumissions,id',
            'url_video' => 'nullable|url',
            'categorie_ids' => 'required|array',
            'categorie_ids.*' => 'integer|exists:categories,id',
        ]);

        $findSoumission = Soumission::find($request->soumission_id);

        if ($findSoumission->statut !== 'Validé') {
            return response()->json(['message' => 'La soumission n\'est pas validée pour être nominée'], 400);
        }

        $lastNominer = null;

        foreach ($request->categorie_ids as $categorie_id) {
            // On vérifie s’il existe déjà un nominé pour cette soumission et cette catégorie
            $nominer = nominee::updateOrCreate(
                [
                    'soumission_id' => $request->soumission_id,
                    'categorie_id' => $categorie_id,
                ],
                [
                    'code' => nominee::generateCode(),
                    'url_video' => $request->url_video,
                    'user_id' => $user->id,
                    'nombre_vote' => 0,
                ]
            );

            $lastNominer = $nominer;
        }

        return response()->json([
            'message' => 'Nomination créée ou mis à jour avec succès',
            'data' => $lastNominer
        ], 201);
    }

    public function deleteNominer($id)
    {
        try {
            $nominer = nominee::findOrFail($id);
            $nominer->delete();

            return response()->json([
                'message' => 'Le nominé a bien été supprimé',
                'status' => 'success',
            ], 200);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la suppression du nominé : ' . $e->getMessage());

            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la suppression du nominé',
                'status' => 'error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
