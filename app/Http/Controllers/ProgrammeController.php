<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgrammeRequest;
use App\Http\Resources\ProgrammeResource;
use App\Models\Programme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProgrammeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $listeProgramme = Programme::with('user')->get();

       return response()->json([
            'message' => 'Liste des programmes',
            'status' => 'success',
            'programmes' => ProgrammeResource::collection($listeProgramme)->resolve()
        ]);
    }
     public function getProgrammes(): JsonResponse
    {
        $programmes = Programme::whereNot('statut', 'Archivé')->with('user')->get();

        return response()->json([
            'message' => 'Liste des programmes',
            'status' => 'success',
            'programmes' => ProgrammeResource::collection($programmes)->resolve()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store(ProgrammeRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();


            $programme = Programme::create(
                [
                    'periode' => $request->periode,
                    'title' => $request->title,
                    'statut' => $request->statut,
                    'prix_solo' => $request->prix_solo,
                    'prix_couple' => $request->prix_couple,
                    'detail' => $request->detail,
                    'afficher_sur' => "Non",
                    'user_id' => $user->id,
                ]
            );

            return response()->json([
                'message' => 'Le programme a bien été enregistré',
                'status' => 'success',
                'programme' => $programme
            ], 201);

         }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de l\'enregistrement du programme',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProgrammeRequest $request, string $id)
    {
        try {
             $user = auth()->user();
            $programme = Programme::find($id);
            $programme->update([
                'periode' => $request->periode,
                'title' => $request->title,
                'statut' => $request->statut,
                'prix_solo' => $request->prix_solo,
                'prix_couple' => $request->prix_couple,
                'detail' => $request->detail,
                'user_id' => $user->id
            ]);
            return response()->json([
                'message' => 'Le programme a bien été mis à jour',
                'status' => 'success',
                'programme' => $programme
            ], 201);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la mise à jour du programme',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }
    }
     public function afficher_sur_form_participant(string $id)
    {
        try {
             $user = auth()->user();
            $programme = Programme::find($id);
            $programme->update([
                'afficher_sur' => $programme->afficher_sur === "Non" ? "Oui" : "Non",
                'user_id' => $user->id
            ]);
            return response()->json([
                'message' => 'Le programme a bien été mis à jour',
                'status' => 'success',
                'programme' => $programme
            ], 201);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la mise à jour du programme',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $programme = Programme::find($id);
            $programme->delete();
            return response()->json([
                'message' => 'Le programme a bien été supprimé',
                'status' => 'success',
            ], 201);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la suppression du programme',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }
    }
}
