<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategorieRequest;
use App\Models\categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $listeCategories = categorie::all();
        return response()->json([
            'categories' => $listeCategories,

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */

    public function store(CategorieRequest $request): \Illuminate\Http\JsonResponse
    {
        try{
            $categorie = categorie::create([
                'nom' => $request->nom,
                'prix' => $request->prix,
                'statut' => $request->statut
            ]);
            return response()->json([
                'message' => 'Categorie enregistré avec succès',
                'status' => 'success',
                'categorie' => $categorie,
            ]);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de l\'enregistrement de la categorie',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }

    }

    public function update(CategorieRequest $request, string $id): \Illuminate\Http\JsonResponse
    {
       try{
            $categorie = categorie::find($id);
            $categorie->update([
                'nom' => $request->nom,
                'prix' => $request->prix,
                'statut' => $request->statut
            ]);
            return response()->json([
                'message' => 'Categorie mis à jour avec succès',
                'status' => 'success',
                'categorie' => $categorie,
            ]);
       }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la mise à jour de la categorie',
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
        //
    }
}
