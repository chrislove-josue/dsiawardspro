<?php

namespace App\Http\Controllers;

use App\Http\Requests\SoumissionRequest;
use App\Mail\SoumissionClarification;
use App\Mail\SoumissionConfirmee;
use App\Mail\SoumissionCompleteeRappel;
use App\Mail\SoumissionFileRecovery;
use App\Mail\SoumissionNonDeposeeRappel;
use App\Models\Soumission;
use App\Models\SoumissionEvaluation;
use App\Models\SoumissionFileRecoveryRequest;
use App\Models\SoumissionPrescreeningEvaluation;
use App\Models\User;
use App\Models\categorie as Category;
use App\Models\nominee as Nominee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class SoumissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $listeSoumissions = Soumission::all();
       return response()->json([
           'soumissions' => $listeSoumissions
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
       public function store(SoumissionRequest $request):JsonResponse
    {
       try{
           // Vérifier si la date limite est dépassée
           $deadline = config('app.submission_deadline');
           if (now()->gte($deadline)) {
               return response()->json([
                   'message' => 'Les candidatures sont closes. La date limite de soumission est dépassée.',
                   'status' => 'error',
               ], 403);
           }

           $photoPath = null;
           if ($request->hasFile('photo')) {
               $photoPath = $request->file('photo')->store('photos', 'public');
           }

           $fichiersProjetPaths = [];
           if ($request->hasFile('fichiersProjet')) {
               $files = $request->file('fichiersProjet');
               if (is_array($files)) {
                   foreach ($files as $file) {
                       if ($file && $file->isValid()) {
                           $fichiersProjetPaths[] = $file->store('fichiers_projets', 'public');
                       }
                   }
               }
           }
           $fichierProjetPath = !empty($fichiersProjetPaths) ? implode(',', $fichiersProjetPaths) : null;


           Log::info($request);

           $projet = Soumission::create([
               'user_id' => auth()->id(),
               'nomPrenom' => $request->nomPrenom,
               'dateNaissance' => $request->dateNaissance,
               'sexe' => $request->sexe,
               'etatCivil' => $request->etatCivil,
               'nationalite' => $request->nationalite,
               'email' => $request->email,
               'ville' => $request->ville,
               'pays' => $request->pays,
               'photo' => $photoPath,

               'secteur' => $request->secteur,
               'profession' => $request->profession,
               'categorie' => $request->categorie,

               'titreProjet' => $request->titreProjet,
               'lieuProjet' => $request->lieuProjet,
               'dateDebut' => $request->dateDebut,
               'dateFin' => $request->dateFin,
               'impact' => $request->impact,
               'beneficiaires' => $request->beneficiaires,
               'resultats' => $request->resultats,
               'indicateurs' => $request->indicateurs,

               'presentation' => $request->presentation,
               'partenaires' => $request->partenaires,
               'etapes' => $request->etapes,
               'fichierProjet' => $fichierProjetPath,
               'lienSiteWeb' => $request->lienSiteWeb,
               'lienVideoDemo' => $request->lienVideoDemo,
           ]);

           Mail::to($projet->email)->send(new SoumissionConfirmee($projet));

           return response()->json([
               'message' => 'Projet soumis avec succès',
               'status' => 'success',
               'projet' => $projet,
           ]);
       }catch(\Exception $e){
           Log::error($e);
           return response()->json([
               'message' => 'Une erreur s\'est produite lors de la soumission du projet',
               'status' => 'error',
           ]);
       }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $showSoumission = Soumission::with([
            'evaluations.jury:id,name,email',
            'prescreeningEvaluations.jury:id,name,email',
            'nominees',
        ])->find($id);
        return response()->json([
            'soumission' => $showSoumission
        ]);
    }

    public function mySoumission()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'message' => 'Utilisateur non authentifié.',
            ], 401);
        }

        $soumission = Soumission::where('user_id', $user->id)->first();

        if (!$soumission) {
            $soumission = Soumission::where('email', $user->email)
                ->latest('updated_at')
                ->latest('id')
                ->first();

            if ($soumission) {
                $soumission->user_id = $user->id;
                $soumission->save();
            }
        }

        return response()->json([
            'soumission' => $soumission,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function statistiqueSoumission()
    {
        $nombreSoumissions = Soumission::count();
        $nombreSoumissionsEnCours = Soumission::where('statut', 'En attente')->count();
        $nombreSoumissionsValide = Soumission::where('statut', 'Validé')->count();
        $nombreSoumissionsRefuses = Soumission::where('statut', 'Refusé')->count();

        $statistiqueSoumission = [
            'nombreSoumissions' => $nombreSoumissions,
            'nombreSoumissionsEnCours' => $nombreSoumissionsEnCours,
            'nombreSoumissionsValide' => $nombreSoumissionsValide,
            'nombreSoumissionsRefuses' => $nombreSoumissionsRefuses
        ];
        return response()->json([
            'statistiqueSoumission' => $statistiqueSoumission
        ]);
    }

    public function incomplete(Request $request)
    {
        // Familles de catégories
        $projetsAboutis = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique'
        ];

        $query = Soumission::with('user:id,telephone')
            ->whereIn('categorie', $projetsAboutis) // Seulement les projets aboutis
            ->where(function ($query) {
                $query->whereNull('lienSiteWeb')
                    ->orWhere('lienSiteWeb', '')
                    ->orWhereNull('lienVideoDemo')
                    ->orWhere('lienVideoDemo', '');
            });

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        $soumissions = $query->latest('id')->get();
        $soumissions->each(function ($soumission) {
            if (!$soumission->user && $soumission->email) {
                $soumission->setRelation('user', User::select('id', 'telephone')->where('email', $soumission->email)->first());
            }
        });

        return response()->json(['soumissions' => $soumissions]);
    }

    public function complete(Request $request)
    {
        $projetsAboutis = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique'
        ];

        $requiredFields = [
            'nomPrenom', 'dateNaissance', 'sexe', 'etatCivil', 'nationalite',
            'email', 'ville', 'pays', 'photo', 'secteur', 'profession',
            'categorie', 'titreProjet', 'lieuProjet', 'dateDebut', 'dateFin',
            'resultats', 'presentation', 'fichierProjet',
        ];

        $query = Soumission::with([
            'user:id,telephone',
            'evaluations.jury:id,name,email',
            'prescreeningEvaluations.jury:id,name,email',
        ]);
        foreach ($requiredFields as $field) {
            $query->whereNotNull($field)->where($field, '<>', '');
        }

        $query->where(function ($categoryQuery) use ($projetsAboutis) {
            $categoryQuery
                ->whereNotIn('categorie', $projetsAboutis)
                ->orWhere(function ($aboutisQuery) {
                    $aboutisQuery
                        ->whereNotNull('lienSiteWeb')
                        ->where('lienSiteWeb', '<>', '')
                        ->whereNotNull('lienVideoDemo')
                        ->where('lienVideoDemo', '<>', '');
                });
        });

        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $storage = Storage::disk('public');
        $soumissions = $query->latest('id')->get()->filter(function (Soumission $soumission) use ($storage) {
            $photoPath = $this->normalizeRecoveryPath((string) $soumission->photo);
            $projectPaths = array_values(array_filter(array_map(
                fn ($path) => $this->normalizeRecoveryPath($path),
                explode(',', (string) $soumission->fichierProjet)
            )));

            return $photoPath !== ''
                && $storage->exists($photoPath)
                && count($projectPaths) > 0
                && collect($projectPaths)->every(fn ($path) => $path !== '' && $storage->exists($path));
        })->values();
        $juryMembers = User::query()
            // Dans le dashboard admin, seuls les admins (role_id=1) sont affichés comme jurés
            ->where('role_id', '1')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'soumissions' => $soumissions,
            'juryMembers' => $juryMembers,
        ]);
    }

    public function completeInventory(Request $request): JsonResponse
    {
        $projetsAboutis = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique',
        ];

        $requiredFields = [
            'nomPrenom', 'dateNaissance', 'sexe', 'etatCivil', 'nationalite',
            'email', 'ville', 'pays', 'photo', 'secteur', 'profession',
            'categorie', 'titreProjet', 'lieuProjet', 'dateDebut', 'dateFin',
            'resultats', 'presentation', 'fichierProjet',
        ];

        $query = Soumission::query()->with('user:id,telephone');
        foreach ($requiredFields as $field) {
            $query->whereNotNull($field)->where($field, '<>', '');
        }

        $query->where(function ($categoryQuery) use ($projetsAboutis) {
            $categoryQuery
                ->whereNotIn('categorie', $projetsAboutis)
                ->orWhere(function ($aboutisQuery) {
                    $aboutisQuery
                        ->whereNotNull('lienSiteWeb')
                        ->where('lienSiteWeb', '<>', '')
                        ->whereNotNull('lienVideoDemo')
                        ->where('lienVideoDemo', '<>', '');
                });
        });

        $soumissions = $query->latest('id')->get();
        $files = [];
        $storage = Storage::disk('public');

        foreach ($soumissions as $soumission) {
            $submissionFiles = [
                ['type' => 'Photo', 'path' => $soumission->photo],
            ];

            foreach (explode(',', (string) $soumission->fichierProjet) as $path) {
                $submissionFiles[] = ['type' => 'Fichier projet', 'path' => $path];
            }

            foreach ($submissionFiles as $file) {
                $path = trim((string) $file['path']);
                if ($path === '') {
                    continue;
                }

                $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
                $segments = explode('/', $normalizedPath);
                $safePath = !in_array('..', $segments, true)
                    && !in_array('.', $segments, true)
                    && !str_contains($normalizedPath, "\0");
                $exists = $safePath && $storage->exists($normalizedPath);
                $encodedPath = implode('/', array_map('rawurlencode', $segments));

                $files[] = [
                    'submissionId' => $soumission->id,
                    'nomPrenom' => $soumission->nomPrenom,
                    'email' => $soumission->email,
                    'telephone' => $soumission->user?->telephone,
                    'categorie' => $soumission->categorie,
                    'titreProjet' => $soumission->titreProjet,
                    'statut' => $soumission->statut,
                    'type' => $file['type'],
                    'path' => $path,
                    'exists' => $exists,
                    'url' => $request->getSchemeAndHttpHost() . '/api/storage/' . $encodedPath,
                ];
            }
        }

        $missingCount = collect($files)->where('exists', false)->count();

        return response()->json([
            'generatedAt' => now()->toISOString(),
            'submissionCount' => $soumissions->count(),
            'fileCount' => count($files),
            'presentCount' => count($files) - $missingCount,
            'missingCount' => $missingCount,
            'files' => $files,
        ]);
    }

    public function downloadCompleteSubmissionFile(Request $request, int $id)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:photo,project'],
            'path' => ['required', 'string', 'max:1024'],
        ]);

        $soumission = Soumission::findOrFail($id);
        $path = $this->normalizeRecoveryPath($validated['path']);
        $segments = explode('/', $path);
        $safePath = !in_array('..', $segments, true)
            && !in_array('.', $segments, true)
            && !str_contains($path, "\0");

        $referenced = $validated['type'] === 'photo'
            ? $this->normalizeRecoveryPath((string) $soumission->photo) === $path
            : collect(explode(',', (string) $soumission->fichierProjet))->contains(
                fn ($projectPath) => $this->normalizeRecoveryPath($projectPath) === $path
            );

        $storage = Storage::disk('public');
        if (!$safePath || !$referenced || !$storage->exists($path)) {
            return response()->json(['message' => 'Ce fichier est absent ou ne correspond pas à cette candidature.'], 404);
        }

        return $storage->download($path, basename($path));
    }

    public function listCompleteFileRecoveryRequests(): JsonResponse
    {
        $requests = SoumissionFileRecoveryRequest::query()
            ->with('soumission:id,nomPrenom,email,titreProjet')
            ->latest('id')
            ->limit(200)
            ->get()
            ->map(function (SoumissionFileRecoveryRequest $recoveryRequest) {
                $status = $recoveryRequest->status;
                if ($status === 'pending' && $recoveryRequest->expires_at->isPast()) {
                    $status = 'expired';
                }

                return [
                    'id' => $recoveryRequest->id,
                    'submissionId' => $recoveryRequest->soumission_id,
                    'nomPrenom' => $recoveryRequest->soumission?->nomPrenom,
                    'email' => $recoveryRequest->soumission?->email,
                    'titreProjet' => $recoveryRequest->soumission?->titreProjet,
                    'files' => collect($recoveryRequest->requested_files)->map(fn ($file) => [
                        'type' => $file['type'],
                        'name' => basename($file['path']),
                    ])->values(),
                    'status' => $status,
                    'sentAt' => $recoveryRequest->sent_at,
                    'expiresAt' => $recoveryRequest->expires_at,
                    'completedAt' => $recoveryRequest->completed_at,
                ];
            });

        return response()->json(['requests' => $requests]);
    }

    public function sendCompleteFileRecoveryRequest(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:5'],
            'files.*.type' => ['required', 'in:photo,project'],
            'files.*.path' => ['required', 'string', 'max:1024'],
        ]);

        $soumission = Soumission::findOrFail($id);
        $result = $this->createCompleteFileRecoveryRequest($soumission, $validated['files']);

        return response()->json($result['data'], $result['status']);
    }

    public function sendBulkCompleteFileRecoveryRequests(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'candidates' => ['required', 'array', 'min:1', 'max:500'],
            'candidates.*.submissionId' => ['required', 'integer', 'distinct', 'exists:soumissions,id'],
            'candidates.*.files' => ['required', 'array', 'min:1', 'max:5'],
            'candidates.*.files.*.type' => ['required', 'in:photo,project'],
            'candidates.*.files.*.path' => ['required', 'string', 'max:1024'],
        ]);

        $sent = 0;
        $failed = 0;
        $skipped = 0;
        $results = [];

        foreach ($validated['candidates'] as $candidate) {
            $soumission = Soumission::find($candidate['submissionId']);
            if (!$soumission) {
                $failed++;
                $results[] = [
                    'submissionId' => $candidate['submissionId'],
                    'status' => 'failed',
                    'message' => 'Candidature introuvable.',
                ];
                continue;
            }

            $currentlyMissing = collect($this->getMissingRecoveryFiles($soumission));
            $filesToRequest = collect($candidate['files'])
                ->filter(function (array $file) use ($currentlyMissing) {
                    $path = $this->normalizeRecoveryPath($file['path']);

                    return $currentlyMissing->contains(
                        fn (array $missingFile) => $missingFile['type'] === $file['type']
                            && $missingFile['path'] === $path
                    );
                })
                ->values()
                ->all();

            if (!$filesToRequest) {
                $skipped++;
                $results[] = [
                    'submissionId' => $soumission->id,
                    'candidateName' => $soumission->nomPrenom,
                    'status' => 'skipped',
                    'message' => 'Aucune pièce demandée ne manque encore pour cette candidature.',
                ];
                continue;
            }

            $result = $this->createCompleteFileRecoveryRequest($soumission, $filesToRequest, true);
            $resultStatus = $result['status'] === 201
                ? 'sent'
                : ($result['status'] === 409 ? 'skipped' : 'failed');
            $results[] = [
                'submissionId' => $soumission->id,
                'candidateName' => $soumission->nomPrenom,
                'status' => $resultStatus,
                'message' => $result['data']['message'],
            ];

            if ($result['status'] === 201) {
                $sent++;
            } elseif ($resultStatus === 'skipped') {
                $skipped++;
            } else {
                $failed++;
            }
        }

        return response()->json([
            'message' => "{$sent} courriel(s) envoyé(s), {$skipped} candidature(s) ignorée(s), {$failed} échec(s).",
            'sent' => $sent,
            'skipped' => $skipped,
            'failed' => $failed,
            'results' => $results,
        ]);
    }

    private function getMissingRecoveryFiles(Soumission $soumission): array
    {
        $projectPaths = array_values(array_unique(array_filter(array_map(
            fn ($path) => $this->normalizeRecoveryPath($path),
            explode(',', (string) $soumission->fichierProjet)
        ))));
        $files = $soumission->photo
            ? [['type' => 'photo', 'path' => $this->normalizeRecoveryPath($soumission->photo)]]
            : [];
        $files = array_merge(
            $files,
            array_map(fn ($path) => ['type' => 'project', 'path' => $path], $projectPaths)
        );
        $storage = Storage::disk('public');

        return array_values(array_filter($files, function (array $file) use ($storage) {
            $path = $file['path'];
            $segments = explode('/', $path);
            $safePath = $path !== ''
                && !in_array('..', $segments, true)
                && !in_array('.', $segments, true)
                && !str_contains($path, "\0");

            return $safePath && !$storage->exists($path);
        }));
    }

    private function createCompleteFileRecoveryRequest(Soumission $soumission, array $files, bool $replaceActiveRequest = false): array
    {
        if (!$soumission->email) {
            return [
                'status' => 422,
                'data' => ['message' => 'Aucune adresse courriel n’est renseignée pour ce candidat.'],
            ];
        }

        $activeRequests = SoumissionFileRecoveryRequest::query()
            ->where('soumission_id', $soumission->id)
            ->where('status', 'pending')
            ->where('expires_at', '>', now());
        if (!$replaceActiveRequest && $activeRequests->exists()) {
            return [
                'status' => 409,
                'data' => ['message' => 'Une demande de récupération est déjà en attente pour ce candidat.'],
            ];
        }

        $projectPaths = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) $soumission->fichierProjet)
        )));
        $allowedFiles = array_merge(
            $soumission->photo ? [['type' => 'photo', 'path' => $soumission->photo]] : [],
            array_map(fn ($path) => ['type' => 'project', 'path' => $path], $projectPaths)
        );
        $storage = Storage::disk('public');
        $requestedFiles = [];
        $seen = [];

        foreach ($files as $file) {
            $normalizedPath = $this->normalizeRecoveryPath($file['path']);
            $key = $file['type'] . '|' . $normalizedPath;
            $segments = explode('/', $normalizedPath);
            $safePath = !in_array('..', $segments, true)
                && !in_array('.', $segments, true)
                && !str_contains($normalizedPath, "\0");
            $isReferenced = collect($allowedFiles)->contains(
                fn ($allowedFile) => $allowedFile['type'] === $file['type']
                    && $this->normalizeRecoveryPath($allowedFile['path']) === $normalizedPath
            );

            if (!$safePath || !$isReferenced || isset($seen[$key]) || $storage->exists($normalizedPath)) {
                return [
                    'status' => 409,
                    'data' => ['message' => 'Une pièce sélectionnée n’est plus manquante ou ne correspond pas à cette candidature. Actualisez l’inventaire.'],
                ];
            }

            $seen[$key] = true;
            $requestedFiles[] = [
                'type' => $file['type'],
                'path' => $normalizedPath,
            ];
        }

        $token = Str::random(64);
        $sentAt = now();
        $expiresAt = $sentAt->copy()->addHours(24);
        $recoveryRequest = SoumissionFileRecoveryRequest::create([
            'soumission_id' => $soumission->id,
            'token_hash' => hash('sha256', $token),
            'requested_files' => $requestedFiles,
            'status' => 'pending',
            'expires_at' => $expiresAt,
        ]);
        $frontendUrl = rtrim(env('FRONTEND_URL', 'https://dsiawards.bj'), '/');
        $recoveryUrl = $frontendUrl . '/recuperation-candidature/' . $token;
        $emailFiles = array_map(fn ($file) => [
            'label' => $file['type'] === 'photo' ? 'Photo du candidat' : 'Document du projet',
            'name' => basename($file['path']),
        ], $requestedFiles);

        try {
            Mail::to($soumission->email)->send(new SoumissionFileRecovery(
                $soumission->nomPrenom,
                $soumission->titreProjet,
                $emailFiles,
                $recoveryUrl,
                $expiresAt->format('d/m/Y à H:i')
            ));
            if ($replaceActiveRequest) {
                SoumissionFileRecoveryRequest::query()
                    ->where('soumission_id', $soumission->id)
                    ->where('status', 'pending')
                    ->where('expires_at', '>', $sentAt)
                    ->where('id', '<>', $recoveryRequest->id)
                    ->update(['status' => 'expired', 'updated_at' => $sentAt]);
            }
            $recoveryRequest->sent_at = $sentAt;
            $recoveryRequest->save();
        } catch (\Throwable $exception) {
            $recoveryRequest->status = 'send_failed';
            $recoveryRequest->save();
            Log::error('Échec de l’envoi d’une demande de récupération de fichiers', [
                'recovery_request_id' => $recoveryRequest->id,
                'submission_id' => $soumission->id,
                'error' => $exception->getMessage(),
            ]);

            return [
                'status' => 502,
                'data' => [
                    'message' => 'La demande a été enregistrée, mais le courriel n’a pas pu être envoyé. Vérifiez la configuration mail avant de réessayer.',
                    'requestId' => $recoveryRequest->id,
                ],
            ];
        }

        return [
            'status' => 201,
            'data' => [
                'message' => 'La demande de récupération a été envoyée.',
                'requestId' => $recoveryRequest->id,
                'expiresAt' => $expiresAt,
            ],
        ];
    }

    private function unavailableFileRecoveryResponse(SoumissionFileRecoveryRequest $recoveryRequest): JsonResponse
    {
        $message = match ($recoveryRequest->status) {
            'completed' => 'Les fichiers de cette demande ont déjà été reçus. Merci pour votre collaboration.',
            'expired' => 'Ce lien a expiré ou a été remplacé par une demande plus récente. Ouvrez le lien du dernier courriel reçu ou contactez l’équipe DSI Awards.',
            'send_failed' => 'Ce lien n’a pas pu être activé. Contactez l’équipe DSI Awards pour recevoir une nouvelle demande.',
            default => 'Ce lien n’est plus actif. Ouvrez le lien du dernier courriel reçu ou contactez l’équipe DSI Awards.',
        };

        return response()->json(['message' => $message], 410)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function showFileRecovery(string $token): JsonResponse
    {
        $recoveryRequest = SoumissionFileRecoveryRequest::query()
            ->with('soumission:id,nomPrenom,titreProjet')
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (!$recoveryRequest) {
            return response()->json([
                'message' => 'Ce lien de récupération est introuvable. Vérifiez que vous utilisez le lien complet reçu par courriel.',
            ], 404)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        if ($recoveryRequest->status !== 'pending') {
            return $this->unavailableFileRecoveryResponse($recoveryRequest);
        }

        if ($recoveryRequest->expires_at->isPast()) {
            $recoveryRequest->status = 'expired';
            $recoveryRequest->save();

            return $this->unavailableFileRecoveryResponse($recoveryRequest);
        }

        return response()->json([
            'candidateName' => $recoveryRequest->soumission->nomPrenom,
            'projectTitle' => $recoveryRequest->soumission->titreProjet,
            'expiresAt' => $recoveryRequest->expires_at,
            'files' => collect($recoveryRequest->requested_files)->values()->map(fn ($file, $index) => [
                'index' => $index,
                'type' => $file['type'],
                'name' => basename($file['path']),
                'label' => $file['type'] === 'photo' ? 'Photo du candidat' : 'Document du projet',
            ])->values(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function submitFileRecovery(Request $request, string $token): JsonResponse
    {
        $recoveryRequest = SoumissionFileRecoveryRequest::query()
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (!$recoveryRequest) {
            return response()->json([
                'message' => 'Ce lien de récupération est introuvable. Vérifiez que vous utilisez le lien complet reçu par courriel.',
            ], 404)->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        }

        if ($recoveryRequest->status !== 'pending') {
            return $this->unavailableFileRecoveryResponse($recoveryRequest);
        }

        if ($recoveryRequest->expires_at->isPast()) {
            $recoveryRequest->status = 'expired';
            $recoveryRequest->save();

            return $this->unavailableFileRecoveryResponse($recoveryRequest);
        }

        $requestedFiles = $recoveryRequest->requested_files;
        $requestedFileCount = count($requestedFiles);
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:5'],
            'files.*' => ['required', 'file', 'max:10240'],
            'requested_indexes' => ['required', 'array', 'size:' . count($request->file('files', []))],
            'requested_indexes.*' => ['required', 'integer', 'min:0', 'max:' . max(0, $requestedFileCount - 1)],
        ], [
            'files.max' => 'Vous pouvez transmettre au maximum 5 fichiers par envoi.',
            'files.*.max' => 'Chaque fichier ne doit pas dépasser 10 Mo.',
        ]);
        $uploadedFiles = $request->file('files', []);
        $requestedIndexes = $validated['requested_indexes'];
        if (array_keys($uploadedFiles) !== array_keys($requestedIndexes)) {
            return response()->json([
                'message' => 'Chaque fichier sélectionné doit être associé à une pièce demandée.',
            ], 422);
        }
        $photoTargetCounts = [];
        foreach ($requestedIndexes as $targetIndex) {
            $targetIndex = (int) $targetIndex;
            if ($requestedFiles[$targetIndex]['type'] === 'photo') {
                $photoTargetCounts[$targetIndex] = ($photoTargetCounts[$targetIndex] ?? 0) + 1;
            }
        }
        if (max($photoTargetCounts ?: [0]) > 1) {
            return response()->json([
                'message' => 'Une seule photo peut être transmise pour la pièce « Photo du candidat ».',
            ], 422);
        }

        $rules = [];
        foreach ($uploadedFiles as $uploadIndex => $uploadedFile) {
            $targetIndex = (int) $requestedIndexes[$uploadIndex];
            $rules["files.$uploadIndex"] = $requestedFiles[$targetIndex]['type'] === 'photo'
                ? ['required', 'file', 'image', 'max:10240']
                : ['required', 'file', 'max:10240'];
        }
        $request->validate($rules, [
            'files.*.max' => 'Chaque fichier ne doit pas dépasser 10 Mo.',
            'files.*.image' => 'Le fichier associé à la photo doit être une image.',
        ]);

        $totalSize = collect($uploadedFiles)->sum(fn ($file) => $file->getSize());
        if ($totalSize > 50 * 1024 * 1024) {
            return response()->json([
                'message' => 'La taille totale des fichiers dépasse 50 Mo. Réduisez leur taille puis réessayez.',
            ], 422);
        }

        $soumission = Soumission::findOrFail($recoveryRequest->soumission_id);
        $currentProjectPaths = array_values(array_filter(array_map(
            'trim',
            explode(',', (string) $soumission->fichierProjet)
        )));
        $storage = Storage::disk('public');
        $uploadedTargetIndexes = array_values(array_unique(array_map('intval', array_values($requestedIndexes))));
        foreach ($uploadedTargetIndexes as $targetIndex) {
            $file = $requestedFiles[$targetIndex];
            $stillReferenced = $file['type'] === 'photo'
                ? $this->normalizeRecoveryPath((string) $soumission->photo) === $file['path']
                : collect($currentProjectPaths)->contains(
                    fn ($path) => $this->normalizeRecoveryPath($path) === $file['path']
                );
            if (!$stillReferenced || $storage->exists($file['path'])) {
                return response()->json([
                    'message' => 'Le dossier a changé depuis l’envoi de la demande. Contactez l’équipe DSI Awards pour obtenir un nouveau lien.',
                ], 409);
            }
        }

        $storedPaths = [];
        $remainingFiles = [];
        try {
            DB::transaction(function () use ($request, $recoveryRequest, $requestedFiles, $requestedIndexes, $uploadedTargetIndexes, $soumission, $storage, &$storedPaths, &$currentProjectPaths, &$remainingFiles) {
                $handledProjectTargets = [];
                foreach ($request->file('files', []) as $uploadIndex => $uploadedFile) {
                    $targetIndex = (int) $requestedIndexes[$uploadIndex];
                    $file = $requestedFiles[$targetIndex];
                    $directory = $file['type'] === 'photo' ? 'photos' : 'fichiers_projets';
                    $storedPath = $uploadedFile->store($directory, 'public');
                    if (!$storedPath || !$storage->exists($storedPath)) {
                        throw new \RuntimeException('Un fichier transmis n’a pas pu être enregistré.');
                    }
                    $storedPaths[] = $storedPath;

                    if ($file['type'] === 'photo') {
                        $soumission->photo = $storedPath;
                        continue;
                    }

                    if (isset($handledProjectTargets[$targetIndex])) {
                        $currentProjectPaths[] = $storedPath;
                    } else {
                        $replacedTarget = false;
                        foreach ($currentProjectPaths as $pathIndex => $existingPath) {
                            if ($this->normalizeRecoveryPath($existingPath) === $file['path']) {
                                $currentProjectPaths[$pathIndex] = $storedPath;
                                $handledProjectTargets[$targetIndex] = true;
                                $replacedTarget = true;
                                break;
                            }
                        }
                        if (!$replacedTarget) {
                            throw new \RuntimeException('La pièce du projet à remplacer est introuvable.');
                        }
                    }
                }

                $soumission->fichierProjet = implode(',', $currentProjectPaths);
                $soumission->save();
                $remainingFiles = collect($requestedFiles)
                    ->values()
                    ->reject(fn ($file, $index) => in_array($index, $uploadedTargetIndexes, true))
                    ->values()
                    ->all();
                $recoveryRequest->requested_files = $remainingFiles;
                if (!$remainingFiles) {
                    $recoveryRequest->status = 'completed';
                    $recoveryRequest->completed_at = now();
                }
                $recoveryRequest->save();
            });
        } catch (\Throwable $exception) {
            foreach ($storedPaths as $storedPath) {
                $storage->delete($storedPath);
            }
            Log::error('Échec de l’enregistrement des pièces de récupération', [
                'recovery_request_id' => $recoveryRequest->id,
                'submission_id' => $soumission->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Les fichiers n’ont pas pu être enregistrés. Réessayez ou contactez l’équipe DSI Awards.',
            ], 500);
        }

        $completed = count($remainingFiles) === 0;
        return response()->json([
            'completed' => $completed,
            'files' => collect($remainingFiles)->values()->map(fn ($file, $index) => [
                'index' => $index,
                'type' => $file['type'],
                'name' => basename($file['path']),
                'label' => $file['type'] === 'photo' ? 'Photo du candidat' : 'Document du projet',
            ]),
            'message' => $completed
                ? 'Tous les fichiers demandés ont bien été reçus et ajoutés à votre candidature. Merci pour votre collaboration. Nous vous présentons encore nos excuses pour ce problème technique.'
                : 'Les fichiers sélectionnés ont bien été reçus. Il reste des pièces à transmettre sur cette même page. Merci pour votre collaboration et veuillez encore nous excuser pour ce problème technique.',
        ]);
    }

    private function normalizeRecoveryPath(string $path): string
    {
        return ltrim(str_replace('\\', '/', trim($path)), '/');
    }

    public function sendCompletionReminder(Request $request)
    {
        $request->validate(['id' => ['nullable', 'integer', 'exists:soumissions,id']]);

        // Familles de catégories - Projets Aboutis
        $projetsAboutis = [
            'DSI Innovant',
            'Administration Territoriale Intelligente',
            'Cybersécurité des Territoires',
            'Inclusion Numérique et Accès Équitable aux Services',
            'ESN et Innovation Numérique pour les Communes et Collectivités',
            'Leadership Féminin et Inclusion Numérique',
            'Production de Contenu Numérique'
        ];

        $query = Soumission::whereIn('categorie', $projetsAboutis) // Seulement les projets aboutis
            ->where(function ($query) {
                $query->whereNull('lienSiteWeb')
                    ->orWhere('lienSiteWeb', '')
                    ->orWhereNull('lienVideoDemo')
                    ->orWhere('lienVideoDemo', '');
            });

        if ($request->filled('id')) {
            $query->whereKey($request->id);
        }

        $soumissions = $query->get();
        $sent = 0;
        $failed = 0;
        foreach ($soumissions as $soumission) {
            if (!$soumission->email) {
                continue;
            }

            try {
                Mail::to($soumission->email)->send(new SoumissionCompleteeRappel(
                    $soumission,
                    rtrim(env('FRONTEND_URL', 'https://www.dsiawards.bj'), '/') . '/modifier-candidature'
                ));
                $sent++;
            } catch (\Throwable $exception) {
                $failed++;
                Log::error('Échec du rappel de candidature incomplète', [
                    'soumission_id' => $soumission->id,
                    'email' => $soumission->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => $sent . ' rappel(s) envoyé(s).' . ($failed ? ' ' . $failed . ' échec(s).' : ''),
            'sent' => $sent,
            'failed' => $failed,
        ]);
    }

    public function sendClarification(Request $request)
    {
        // Familles de catégories - Projets Prometteurs et Transversale
        $projetsPrometteursEtTransversale = [
            'Territoires Connectés et Villes Intelligentes',
            'Gouvernance Locale par la Donnée',
            'Transition Écologique et Développement Durable',
            'Prix Coup de Cœur du Public'
        ];

        $query = Soumission::whereIn('categorie', $projetsPrometteursEtTransversale);

        if ($request->filled('id')) {
            $query->whereKey($request->id);
        }

        $soumissions = $query->get();
        $sent = 0;
        $failed = 0;
        foreach ($soumissions as $soumission) {
            if (!$soumission->email) {
                continue;
            }

            try {
                Mail::to($soumission->email)->send(new SoumissionClarification($soumission));
                $sent++;
            } catch (\Throwable $exception) {
                $failed++;
                Log::error('Échec du mail de clarification', [
                    'soumission_id' => $soumission->id,
                    'email' => $soumission->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => $sent . ' mail(s) de clarification envoyé(s).' . ($failed ? ' ' . $failed . ' échec(s).' : ''),
            'sent' => $sent,
            'failed' => $failed,
        ]);
    }

    public function usersWithoutSubmission()
    {
        $users = User::query()
            ->where('statut', 'Actif')
            ->where(function ($query) {
                $query->whereNull('role_id')->orWhere('role_id', '!=', '1');
            })
            ->whereDoesntHave('soumissions')
            ->latest('id')
            ->get(['id', 'name', 'email', 'telephone', 'created_at']);

        return response()->json(['users' => $users]);
    }

    public function sendSubmissionReminder(Request $request)
    {
        $request->validate([
            'id' => ['nullable', 'integer', 'exists:users,id'],
            'ids' => ['nullable', 'array'],
            'ids.*' => ['integer', 'exists:users,id'],
        ]);

        $query = User::query()
            ->where('statut', 'Actif')
            ->where(function ($query) {
                $query->whereNull('role_id')->orWhere('role_id', '!=', '1');
            })
            ->whereDoesntHave('soumissions');

        if ($request->filled('id')) {
            $query->whereKey($request->id);
        }

        if ($request->filled('ids')) {
            $query->whereIn('id', $request->input('ids'));
        }

        $users = $query->get(['id', 'name', 'email']);
        $sent = 0;
        $failed = 0;

        foreach ($users as $user) {
            if (!$user->email) {
                continue;
            }

            try {
                Mail::to($user->email)->send(new SoumissionNonDeposeeRappel(
                    $user,
                    rtrim(env('FRONTEND_URL', 'https://www.dsiawards.bj'), '/') . '/soumissionner',
                    'jeudi 17 septembre 2026 à 12h00'
                ));
                $sent++;
            } catch (\Throwable $exception) {
                $failed++;
                Log::error('Échec du rappel de candidature non déposée', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return response()->json([
            'message' => $sent . ' rappel(s) envoyé(s).' . ($failed ? ' ' . $failed . ' échec(s).' : ''),
            'sent' => $sent,
            'failed' => $failed,
        ]);
    }

    public function updateStatutSoumission(Request $request, string $id)
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:En attente,Validé,Refusé'],
        ]);
        $soumission = Soumission::findOrFail($id);
        $soumission->statut = $validated['statut'];
        $soumission->save();
        return response()->json([
            'message' => 'Statut de soumission mis à jour avec succès',
            'status' => 'success',
            'soumission' => $soumission,
        ]);
    }

    public function preselectionnees()
    {
        $soumissions = Soumission::with([
            'evaluations.jury:id,name,email',
            'user:id,telephone',
            'nominees',
        ])
            ->where('statut', 'Validé')
            ->orderBy('categorie')
            ->orderBy('nomPrenom')
            ->get();

        $juryMembers = User::query()
            // Dans le dashboard admin, seuls les admins (role_id=1) sont affichés comme jurés
            ->where('role_id', '1')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'soumissions' => $soumissions,
            'juryMembers' => $juryMembers,
        ]);
    }

    /**
     * Endpoint pour le panel prescreening (jury panel)
     * Affiche uniquement les jurés avec role_id=3
     */
    public function prescreeningPanel()
    {
        $soumissions = Soumission::with([
            'prescreeningEvaluations.jury:id,name,email',
            'user:id,telephone',
            'nominees',
        ])
            ->where('statut', 'Validé')
            ->orderBy('categorie')
            ->orderBy('nomPrenom')
            ->get();

        $juryMembers = User::query()
            // Dans le panel jury, seuls les jurés (role_id=3) sont affichés
            ->where('role_id', '3')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'soumissions' => $soumissions,
            'juryMembers' => $juryMembers,
        ]);
    }

    public function savePrescreeningEvaluation(Request $request, string $id)
    {
        $reviewValues = ['Conforme', 'Partiellement conforme', 'Non démontré', 'Non applicable'];
        $criteria = ['innovation', 'impact_potentiel', 'originalite', 'faisabilite', 'reproductibilite', 'preuves_materielles'];
        $rules = [
            'criteria_reviews' => ['nullable', 'array'],
            'decision' => ['nullable', 'in:A_retenir,A_discuter,Ne_pas_retenir'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ];

        foreach ($criteria as $criterion) {
            $rules["criteria_reviews.$criterion.assessment"] = ['nullable', 'in:' . implode(',', $reviewValues)];
            $rules["criteria_reviews.$criterion.comment"] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);
        $soumission = Soumission::findOrFail($id);
        $evaluation = SoumissionPrescreeningEvaluation::updateOrCreate(
            [
                'soumission_id' => $soumission->id,
                'jury_id' => auth()->id(),
            ],
            [
                'criteria_reviews' => $validated['criteria_reviews'] ?? null,
                'decision' => $validated['decision'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Avis de présélection enregistré.',
            'evaluation' => $evaluation->load('jury:id,name,email'),
        ]);
    }

    public function savePreselectionDecision(Request $request, string $id)
    {
        $validated = $request->validate([
            'statut' => ['required', 'in:Validé,Refusé,En attente'],
        ]);
        $soumission = Soumission::findOrFail($id);
        $soumission->statut = $validated['statut'];
        $soumission->save();

        return response()->json([
            'message' => 'Délibération de présélection enregistrée.',
            'soumission' => $soumission,
        ]);
    }

    public function saveNominationDecision(Request $request, string $id)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:Nominé,Non nominé'],
        ]);
        $soumission = Soumission::findOrFail($id);

        if ($soumission->statut !== 'Validé') {
            return response()->json(['message' => 'Seules les candidatures présélectionnées peuvent faire l’objet d’une délibération de nomination.'], 422);
        }

        $category = Category::where('nom', $soumission->categorie)->first();
        if (!$category) {
            return response()->json(['message' => 'La catégorie de cette candidature ne correspond à aucune catégorie de nomination.'], 422);
        }

        return DB::transaction(function () use ($validated, $soumission, $category) {
            $existingNominee = Nominee::where('soumission_id', $soumission->id)
                ->where('categorie_id', $category->id)
                ->first();

            if ($validated['decision'] === 'Nominé') {
                if (!$existingNominee) {
                    $existingNominee = Nominee::create([
                        'soumission_id' => $soumission->id,
                        'categorie_id' => $category->id,
                        'code' => Nominee::generateCode(),
                        'url_video' => $soumission->lienVideoDemo,
                        'user_id' => auth()->id(),
                        'nombre_vote' => 0,
                    ]);
                }
            } elseif ($existingNominee) {
                $hasVotes = (int) $existingNominee->nombre_vote > 0 || $existingNominee->vote()->exists();
                if ($hasVotes) {
                    return response()->json(['message' => 'Cette candidature a déjà reçu des votes ; sa nomination ne peut pas être retirée.'], 422);
                }
                $existingNominee->delete();
            }

            $soumission->nomination_decision = $validated['decision'];
            $soumission->save();

            return response()->json([
                'message' => $validated['decision'] === 'Nominé'
                    ? 'Candidature ajoutée à la liste des nominés.'
                    : 'Candidature non retenue dans la liste des nominés.',
                'decision' => $soumission->nomination_decision,
                'nominee' => $existingNominee?->fresh(),
            ]);
        });
    }

    public function saveCompleteEvaluation(Request $request, string $id)
    {
        $validated = $request->validate([
            'criteria_scores' => ['nullable', 'array'],
            'criteria_scores.presentation' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.impact' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.innovation' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.disruption' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.faisabilite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.fonctionnalite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.pitch' => ['nullable', 'integer', 'min:0', 'max:6'],
            'criteria_scores.interoperabilite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'decision' => ['nullable', 'in:Accepte,Refuse'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ]);

        $soumission = Soumission::findOrFail($id);
        $criteriaScores = $validated['criteria_scores'] ?? [];
        $criteriaScores = array_filter($criteriaScores, fn ($value) => $value !== null && $value !== '');
        $totalNote = array_sum(array_map('intval', $criteriaScores));

        $evaluation = SoumissionEvaluation::updateOrCreate(
            [
                'soumission_id' => $soumission->id,
                'jury_id' => auth()->id(),
            ],
            [
                'criteria_scores' => !empty($criteriaScores) ? $criteriaScores : null,
                'note' => $totalNote > 0 ? $totalNote : null,
                'total_note' => $totalNote > 0 ? $totalNote : null,
                'decision' => $validated['decision'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Évaluation partielle enregistrée avec succès.',
            'evaluation' => $evaluation->load('jury:id,name,email'),
        ]);
    }

    public function saveEvaluation(Request $request, string $id)
    {
        $validated = $request->validate([
            'criteria_scores' => ['nullable', 'array'],
            'criteria_scores.presentation' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.impact' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.innovation' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.disruption' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.faisabilite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.fonctionnalite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'criteria_scores.pitch' => ['nullable', 'integer', 'min:0', 'max:6'],
            'criteria_scores.interoperabilite' => ['nullable', 'integer', 'min:0', 'max:2'],
            'decision' => ['nullable', 'in:Accepte,Refuse'],
            'commentaire' => ['nullable', 'string', 'max:5000'],
        ]);

        $soumission = Soumission::findOrFail($id);
        $criteriaScores = $validated['criteria_scores'] ?? [];
        $criteriaScores = array_filter($criteriaScores, fn ($value) => $value !== null && $value !== '');
        $totalNote = array_sum(array_map('intval', $criteriaScores));
        $evaluation = SoumissionEvaluation::updateOrCreate(
            [
                'soumission_id' => $soumission->id,
                'jury_id' => auth()->id(),
            ],
            [
                'criteria_scores' => !empty($criteriaScores) ? $criteriaScores : null,
                'note' => $totalNote > 0 ? $totalNote : null,
                'total_note' => $totalNote > 0 ? $totalNote : null,
                'decision' => $validated['decision'] ?? null,
                'commentaire' => $validated['commentaire'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Évaluation enregistrée avec succès.',
            'evaluation' => $evaluation->load('jury:id,name,email'),
        ]);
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
        Log::info('=== UPDATE METHOD CALLED ===', ['id' => $id]);
        try {
            // Vérifier si la date limite est dépassée
            $deadline = config('app.submission_deadline');
            if (now()->gte($deadline)) {
                return response()->json([
                    'message' => 'Les candidatures sont closes. La date limite de modification est dépassée.',
                    'status' => 'error',
                ], 403);
            }

            $soumission = Soumission::find($id);

            if (!$soumission) {
                Log::error('Soumission non trouvée', ['id' => $id]);
                return response()->json([
                    'message' => 'Soumission non trouvée',
                    'status' => 'error',
                ], 404);
            }

            if ($soumission->user_id && (int) $soumission->user_id !== (int) auth()->id()) {
                return response()->json([
                    'message' => 'Cette candidature ne vous appartient pas.',
                    'status' => 'error',
                ], 403);
            }

            // Déterminer la famille de catégorie pour la validation conditionnelle
            $categoryName = $soumission->categorie;
            $projetsAboutis = [
                'DSI Innovant',
                'Administration Territoriale Intelligente',
                'Cybersécurité des Territoires',
                'Inclusion Numérique et Accès Équitable aux Services',
                'ESN et Innovation Numérique pour les Communes et Collectivités',
                'Leadership Féminin',
                'Production de Contenu'
            ];
            $isAboutis = in_array($categoryName, $projetsAboutis);

            // Validation conditionnelle
            $validationRules = [
                'nomPrenom' => 'required|string|max:255',
                'dateNaissance' => 'required|date',
                'sexe' => 'required|string',
                'etatCivil' => 'required|string',
                'nationalite' => 'required|string',
                'email' => 'required|email',
                'ville' => 'required|string',
                'pays' => 'required|string',
                'photo' => 'nullable|image|max:2048',
                'secteur' => 'required|string',
                'profession' => 'required|string',
                'categorie' => 'required|string',
                'titreProjet' => 'required|string',
                'lieuProjet' => 'required|string',
                'dateDebut' => 'required|date',
                'dateFin' => 'required|date',
                'impact' => 'nullable|string',
                'beneficiaires' => 'nullable|string',
                'resultats' => 'required|string',
                'indicateurs' => 'nullable|string',
                'presentation' => 'required|string',
                'fichiersProjet' => 'nullable|array|max:5',
                'fichiersProjet.*' => 'file|max:10240',
            ];

            // Validation conditionnelle pour site web et vidéo
            if ($isAboutis) {
                $validationRules['lienSiteWeb'] = 'required|url|max:2048';
                $validationRules['lienVideoDemo'] = 'required|url|max:2048';
            } else {
                $validationRules['lienSiteWeb'] = 'nullable|url|max:2048';
                $validationRules['lienVideoDemo'] = 'nullable|url|max:2048';
            }

            $request->validate($validationRules);

            $newFiles = $request->file('fichiersProjet', []);
            $existingFiles = $request->input('existing_fichiers', []);
            $newFileCount = is_array($newFiles) ? count($newFiles) : ($newFiles ? 1 : 0);
            $existingFileCount = is_array($existingFiles) ? count($existingFiles) : ($existingFiles ? 1 : 0);
            if ($newFileCount + $existingFileCount > 5) {
                return response()->json([
                    'message' => 'Maximum 5 fichiers de projet autorisés.',
                    'status' => 'error',
                ], 422);
            }

            // Ne jamais journaliser le payload complet : il contient des données
            // personnelles (identité, coordonnées, description du projet).
            Log::info('Update soumission request', [
                'id' => $id,
                'user_id' => $soumission->user_id,
                'has_photo' => $request->hasFile('photo'),
                'new_files_count' => $newFileCount,
                'existing_files_count' => $existingFileCount,
            ]);

            if (!$soumission->user_id) {
                if ($soumission->email !== auth()->user()->email) {
                    return response()->json([
                        'message' => 'Cette candidature ne vous appartient pas.',
                        'status' => 'error',
                    ], 403);
                }

                $soumission->user_id = auth()->id();
            }

            Log::info('Soumission trouvée', ['soumission' => $soumission->id]);
            Log::info('Fichiers reçus pour la mise à jour', [
                'hasPhoto' => $request->hasFile('photo'),
                'photoName' => $request->file('photo')?->getClientOriginalName(),
                'hasFichiersProjet' => $request->hasFile('fichiersProjet'),
            ]);

            // Gérer la photo
            if ($request->hasFile('photo')) {
                Log::info('Nouvelle photo reçue');
                $photoPath = $request->file('photo')->store('photos', 'public');
                $soumission->photo = $photoPath;
            } elseif ($request->has('existing_photo')) {
                Log::info('Photo existante conservée', ['existing_photo' => $request->existing_photo]);
                $soumission->photo = $request->existing_photo;
            }

            // Gérer les fichiers projet multiples
            $fichiersProjetPaths = [];
            if ($request->hasFile('fichiersProjet')) {
                $files = $request->file('fichiersProjet');
                if (is_array($files)) {
                    foreach ($files as $file) {
                        if ($file && $file->isValid()) {
                            $fichiersProjetPaths[] = $file->store('fichiers_projets', 'public');
                        }
                    }
                }
            }

            // Ajouter les fichiers existants qui doivent être conservés
            if ($request->has('existing_fichiers')) {
                $existingFiles = $request->input('existing_fichiers');
                if (is_array($existingFiles)) {
                    $fichiersProjetPaths = array_merge($fichiersProjetPaths, $existingFiles);
                }
            }

            // Supprimer les fichiers qui ne sont plus dans la liste
            $oldFiles = $soumission->fichierProjet ? explode(',', $soumission->fichierProjet) : [];
            foreach ($oldFiles as $oldFile) {
                if (!in_array($oldFile, $fichiersProjetPaths) && file_exists(storage_path('app/public/' . $oldFile))) {
                    unlink(storage_path('app/public/' . $oldFile));
                }
            }

            // Mettre à jour les fichiers projet
            if (!empty($fichiersProjetPaths)) {
                $soumission->fichierProjet = implode(',', $fichiersProjetPaths);
            } else {
                $soumission->fichierProjet = null;
            }

            // Mettre à jour les champs texte (seulement si non vides)
            if ($request->filled('nomPrenom')) $soumission->nomPrenom = $request->nomPrenom;
            if ($request->filled('dateNaissance')) $soumission->dateNaissance = $request->dateNaissance;
            if ($request->filled('sexe')) $soumission->sexe = $request->sexe;
            if ($request->filled('etatCivil')) $soumission->etatCivil = $request->etatCivil;
            if ($request->filled('nationalite')) $soumission->nationalite = $request->nationalite;
            if ($request->filled('email')) $soumission->email = $request->email;
            if ($request->filled('ville')) $soumission->ville = $request->ville;
            if ($request->filled('pays')) $soumission->pays = $request->pays;
            if ($request->filled('secteur')) $soumission->secteur = $request->secteur;
            if ($request->filled('profession')) $soumission->profession = $request->profession;
            if ($request->filled('categorie')) $soumission->categorie = $request->categorie;
            if ($request->filled('titreProjet')) $soumission->titreProjet = $request->titreProjet;
            if ($request->filled('lieuProjet')) $soumission->lieuProjet = $request->lieuProjet;
            if ($request->filled('dateDebut')) $soumission->dateDebut = $request->dateDebut;
            if ($request->filled('dateFin')) $soumission->dateFin = $request->dateFin;
            if ($request->filled('impact')) $soumission->impact = $request->impact;
            if ($request->filled('beneficiaires')) $soumission->beneficiaires = $request->beneficiaires;
            if ($request->filled('resultats')) $soumission->resultats = $request->resultats;
            if ($request->filled('indicateurs')) $soumission->indicateurs = $request->indicateurs;
            if ($request->filled('presentation')) $soumission->presentation = $request->presentation;
            if ($request->filled('partenaires')) $soumission->partenaires = $request->partenaires;
            if ($request->filled('etapes')) $soumission->etapes = $request->etapes;
            if ($request->filled('lienSiteWeb')) $soumission->lienSiteWeb = $request->lienSiteWeb;
            if ($request->filled('lienVideoDemo')) $soumission->lienVideoDemo = $request->lienVideoDemo;

            Log::info('Tentative de sauvegarde');
            $soumission->save();
            Log::info('Sauvegarde réussie');

            return response()->json([
                'message' => 'Candidature modifiée avec succès',
                'status' => 'success',
                'soumission' => $soumission,
            ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la modification de la candidature: ' . $e->getMessage(),
                'status' => 'error',
            ], 500);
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
