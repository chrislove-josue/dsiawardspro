<?php

namespace App\Http\Controllers;

use App\Http\Requests\PubliciteRequest;
use App\Models\Publicite;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PubliciteController extends Controller
{
    public function store(PubliciteRequest $request)
    {

        $publicite = $request->all();

        // Handle file uploads
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('publicites/images', 'public');
            $publicite['image_path'] = $imagePath;
        }

        $publiciteModel = Publicite::create([
            'titre' => $publicite['titre'],
            'description' => $publicite['description'] ?? null,
            'url' => $imagePath ?? null,
            'url_redirect' => $publicite['url_redirect'] ?? null,
            'type' => $publicite['type'],
            'emplacement' => $publicite['emplacement'],
            'date_debut' => $publicite['date_debut'] ?? null,
            'date_fin' => $publicite['date_fin'] ?? null,
            'statut' => 'Activé',
        ]);

        Cache::forget('publicites.actives');

        return response()->json([
            'message' => 'Publicité créée avec succès',
            'publicite' => $publiciteModel
        ], 201);
    }

    public function afficherPublicite()
    {
        return response()->json([
            'HautFAQ' => [],
            'HautListePrix' => [],
            'Banniere' => [],
            'Footer' => []
        ], 200);
    }
}
