<?php

namespace App\Http\Controllers;

use App\Models\Keynote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\KeynoteSelectionnee;
use App\Mail\KeynoteRejetee;

class KeynoteController extends Controller
{
    public function index()
    {
        return Keynote::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string',
            'type' => 'required|in:sponsor,expert',
            'organisateur' => 'nullable|string',
            'nom_intervenant' => 'required|string',
            'email' => 'nullable|email',
            'biographie' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'probleme_aborde' => 'nullable|string',
            'solution_presentee' => 'nullable|string',
            'cas_utilisation' => 'nullable|string',
            'grands_points' => 'nullable|string',
            'duree' => 'sometimes|integer',
            'format' => 'nullable|string',
            'statut' => 'sometimes|in:propose,valide,rejete'
        ]);

        // Upload photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validated['photo_path'] = $photoPath;
        }

        // Remove file from validated array before creating
        unset($validated['photo']);

        $keynote = Keynote::create($validated);

        return response()->json($keynote, 201);
    }

    public function show($id)
    {
        return Keynote::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $keynote = Keynote::findOrFail($id);
        $validated = $request->validate([
            'titre' => 'sometimes|string',
            'type' => 'sometimes|in:sponsor,expert',
            'organisateur' => 'nullable|string',
            'nom_intervenant' => 'sometimes|string',
            'biographie' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'probleme_aborde' => 'nullable|string',
            'solution_presentee' => 'nullable|string',
            'cas_utilisation' => 'nullable|string',
            'grands_points' => 'nullable|string',
            'duree' => 'sometimes|integer',
            'format' => 'nullable|string',
            'statut' => 'sometimes|in:propose,valide,rejete'
        ]);

        $oldStatut = $keynote->statut;

        // Upload photo if provided
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($keynote->photo_path) {
                Storage::disk('public')->delete($keynote->photo_path);
            }
            $photoPath = $request->file('photo')->store('photos', 'public');
            $validated['photo_path'] = $photoPath;
        }

        unset($validated['photo']);
        $keynote->update($validated);
        
        // Envoyer email si le statut change à "valide" ou "rejete"
        if (isset($validated['statut']) && $validated['statut'] !== $oldStatut) {
            $data = [
                'titre' => $keynote->titre,
                'type' => $keynote->type,
                'organisateur' => $keynote->organisateur,
                'nom_intervenant' => $keynote->nom_intervenant,
            ];
            
            if ($validated['statut'] === 'valide') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteSelectionnee($data));
            } elseif ($validated['statut'] === 'rejete') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteRejetee($data));
            }
        }
        
        return $keynote;
    }

    public function destroy($id)
    {
        $keynote = Keynote::findOrFail($id);
        
        // Supprimer fichier
        if ($keynote->photo_path) {
            Storage::disk('public')->delete($keynote->photo_path);
        }
        
        $keynote->delete();
        return response()->json(null, 204);
    }

    public function evaluate(Request $request, $id)
    {
        $keynote = Keynote::findOrFail($id);
        $validated = $request->validate([
            'note' => 'sometimes|integer|min:0|max:20',
            'commentaire' => 'nullable|string',
            'statut' => 'sometimes|in:valide,rejete'
        ]);

        $updateData = [];

        if (isset($validated['note'])) {
            $updateData['note_jury'] = $validated['note'];
        }
        if (isset($validated['commentaire'])) {
            $updateData['commentaire_jury'] = $validated['commentaire'];
        }
        if (isset($validated['statut'])) {
            $updateData['statut'] = $validated['statut'];
        }

        $keynote->update($updateData);

        // Envoyer email si le statut change
        if (isset($validated['statut'])) {
            $data = [
                'titre' => $keynote->titre,
                'type' => $keynote->type,
                'organisateur' => $keynote->organisateur,
                'nom_intervenant' => $keynote->nom_intervenant,
            ];

            if ($validated['statut'] === 'valide') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteSelectionnee($data));
            } elseif ($validated['statut'] === 'rejete') {
                Mail::to($keynote->email ?? 'contact@dsiawards.bj')->send(new KeynoteRejetee($data));
            }
        }

        return response()->json($keynote, 200);
    }
}
