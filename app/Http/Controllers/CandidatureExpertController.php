<?php

namespace App\Http\Controllers;

use App\Models\CandidatureExpert;
use App\Models\Panel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidatureSelectionnee;
use App\Mail\CandidatureRejetee;

class CandidatureExpertController extends Controller
{
    public function index()
    {
        return CandidatureExpert::with('panel')->get();
    }

    public function store(Request $request)
    {
        try {
            \Log::info('CandidatureExpertController@store - Request received', [
                'panel_id' => $request->panel_id,
                'nom' => $request->nom,
                'email' => $request->email,
                'has_photo' => $request->hasFile('photo'),
                'has_cv' => $request->hasFile('cv')
            ]);

            $validated = $request->validate([
                'panel_id' => 'required|exists:panels,id',
                'nom' => 'required|string',
                'prenom' => 'required|string',
                'email' => 'required|email|unique:candidatures_experts',
                'telephone' => 'required|string',
                'pays' => 'nullable|string',
                'ville' => 'nullable|string',
                'organisation' => 'nullable|string',
                'fonction_actuelle' => 'nullable|string',
                'domaine_expertise' => 'nullable|string',
                'annees_experience' => 'nullable|integer',
                'biographie' => 'nullable|string',
                'linkedin' => 'nullable|string',
                'site_web' => 'nullable|string',
                'role_souhaite' => 'required|in:paneliste,moderateur',
                'motivation' => 'required|string',
                'photo' => 'required|image|max:2048',
                'cv' => 'nullable|file|mimes:pdf|max:5120'
            ]);

            \Log::info('Validation passed');

            // Upload photo
            if ($request->hasFile('photo')) {
                \Log::info('Uploading photo');
                $photoPath = $request->file('photo')->store('photos', 'public');
                $validated['photo_path'] = $photoPath;
                \Log::info('Photo uploaded: ' . $photoPath);
            }

            // Upload CV (optionnel)
            if ($request->hasFile('cv')) {
                \Log::info('Uploading CV');
                $cvPath = $request->file('cv')->store('cvs', 'public');
                $validated['cv_path'] = $cvPath;
                \Log::info('CV uploaded: ' . $cvPath);
            }

            // Remove files from validated array before creating
            unset($validated['photo'], $validated['cv']);

            \Log::info('Creating candidature');
            $candidature = CandidatureExpert::create($validated);
            \Log::info('Candidature created: ' . $candidature->id);

            return response()->json($candidature, 201);
        } catch (\Exception $e) {
            \Log::error('CandidatureExpertController@store - Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        return CandidatureExpert::with('panel')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $candidature = CandidatureExpert::with('panel')->findOrFail($id);
        $validated = $request->validate([
            'statut' => 'sometimes|in:nouvelle,en_etude,selectionne,reserve,non_retenu',
            'note_interne' => 'sometimes|integer'
        ]);
        
        $oldStatut = $candidature->statut;
        $candidature->update($validated);
        
        // Envoyer email si le statut change à "selectionne" ou "non_retenu"
        if (isset($validated['statut']) && $validated['statut'] !== $oldStatut) {
            $panel = $candidature->panel;
            $panelNumero = 1; // Calculer le numéro du panel (à adapter selon votre logique)
            
            $data = [
                'prenom' => $candidature->prenom,
                'nom' => $candidature->nom,
                'email' => $candidature->email,
                'panel_titre' => $panel ? $panel->titre : 'Panel inconnu',
                'panel_numero' => $panelNumero,
                'role_souhaite' => $candidature->role_souhaite,
            ];
            
            if ($validated['statut'] === 'selectionne') {
                Mail::to($candidature->email)->send(new CandidatureSelectionnee($data));
            } elseif ($validated['statut'] === 'non_retenu') {
                Mail::to($candidature->email)->send(new CandidatureRejetee($data));
            }
        }
        
        return $candidature;
    }

    public function destroy($id)
    {
        $candidature = CandidatureExpert::findOrFail($id);
        
        // Supprimer fichiers
        if ($candidature->photo_path) {
            Storage::disk('public')->delete($candidature->photo_path);
        }
        if ($candidature->cv_path) {
            Storage::disk('public')->delete($candidature->cv_path);
        }
        
        $candidature->delete();
        return response()->json(null, 204);
    }

    public function evaluate(Request $request, $id)
    {
        $candidature = CandidatureExpert::findOrFail($id);
        $validated = $request->validate([
            'note' => 'sometimes|integer|min:0|max:30',
            'commentaire' => 'nullable|string',
            'statut' => 'sometimes|in:selectionne,non_retenu,reserve'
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

        $candidature->update($updateData);

        // Envoyer email si le statut change
        if (isset($validated['statut'])) {
            $panel = $candidature->panel;
            $panelNumero = 1;

            $data = [
                'prenom' => $candidature->prenom,
                'nom' => $candidature->nom,
                'email' => $candidature->email,
                'panel_titre' => $panel ? $panel->titre : 'Panel inconnu',
                'panel_numero' => $panelNumero,
                'role_souhaite' => $candidature->role_souhaite,
            ];

            if ($validated['statut'] === 'selectionne') {
                Mail::to($candidature->email)->send(new CandidatureSelectionnee($data));
            } elseif ($validated['statut'] === 'non_retenu') {
                Mail::to($candidature->email)->send(new CandidatureRejetee($data));
            }
        }

        return response()->json($candidature, 200);
    }
}
