<?php

namespace App\Http\Controllers;

use App\Models\Panel;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function index()
    {
        return Panel::where('statut', 'actif')->get();
    }

    public function show($id)
    {
        return Panel::with(['panelistesSelectionnes', 'moderateurSelectionne'])->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string',
            'objectif' => 'required|string',
            'axes_discussion' => 'required|array',
            'statut' => 'sometimes|in:actif,inactif'
        ]);

        $panel = Panel::create($validated);
        return response()->json($panel, 201);
    }

    public function update(Request $request, $id)
    {
        $panel = Panel::findOrFail($id);
        $validated = $request->validate([
            'titre' => 'sometimes|string',
            'objectif' => 'sometimes|string',
            'axes_discussion' => 'sometimes|array',
            'statut' => 'sometimes|in:actif,inactif'
        ]);

        $panel->update($validated);
        return $panel;
    }

    public function destroy($id)
    {
        $panel = Panel::findOrFail($id);
        $panel->delete();
        return response()->json(null, 204);
    }
}
