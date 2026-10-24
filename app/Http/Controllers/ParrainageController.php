<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParrainageRequest;
use App\Models\Parrainage;
use Illuminate\Http\Request;

class ParrainageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $listeParrainages = Parrainage::all();
       return response()->json([
           'parrainages' => $listeParrainages
       ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ParrainageRequest $request)
    {

        try{
            $parrainage = Parrainage::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'entreprise' => $request->entreprise,
                'numero' => $request->numero,
            ]);
            
            return response()->json([
                'message' => 'Parrainage enregistré avec succès',
                'status' => 'success',
                'parrainage' => $parrainage,
            ]);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de l\'enregistrement du parrainage',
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
