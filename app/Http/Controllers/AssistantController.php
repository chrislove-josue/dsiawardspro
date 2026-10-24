<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssistantRequest;
use App\Http\Resources\AssistantPublicResource;
use App\Http\Resources\AssistantResource;
use App\Mail\NotificationParticipant;
use App\Mail\Rejection;
use App\Mail\Validation;
use App\Models\Assistant;
use App\Models\Programme;
use App\Services\StatistiqueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;


class AssistantController extends Controller
{

    protected $stats;

    public function __construct(StatistiqueService $stats)
    {
        $this->stats = $stats;
    }


    public function index()
    {
        $listeAssistants = Assistant::with('programmes', 'payment')->where('edition', "2025")->get();
        return response()->json([
            'assistants' => AssistantResource::collection($listeAssistants),
            'message' => 'Liste des assistants',
            'status' => 'success',
        ]);
    }

    public function assistantsPublic(): JsonResponse
    {
        $listeAssistants = Assistant::with('programmes')->where('edition', "2025")->get();
        return response()->json([
            'participants' => AssistantPublicResource::collection($listeAssistants),
            'message' => 'Liste des participants',
            'status' => 'success',
        ]);
    }

    public function store(AssistantRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();

            // Création de l'assistant
            $participant = Assistant::create([
                'nom' => $user->name,
                'profil' => $request->profil,
                'nom_sponsor' => $request->nom_sponsor,
                'email' => $user->email,
                'telephone' => $user->telephone,
                'edition' => date('Y'),
                'formule' => $request->formule,
                'user_id' => $user->id
            ]);

            // Association des programmes
            $participant->programmes()->sync($request->programme_ids);

            $this->stats->incrementParticipants();
            $this->stats->incrementGratuitOuPayant($participant->montant ?? 0);


            return response()->json([
                'message' => 'Inscription effectuée avec succès !',
                'status' => 'success',
                'assistant' => $participant->load('programmes'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de l\'enregistrement de votre participation',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function rejectParticipant(Request $request, string $id): JsonResponse
    {
        $validation = $request->validate([
            'reason' => 'required',
        ]);

        Log::info($request);

        $participant = Assistant::findOrFail($id);
        $participant->statut = 'Rejeté';
        $participant->save();

        $data_email = [
            'reason' => $request->reason,
            'nom' => $participant->nom
        ];

        try {
            Mail::to($participant->email)->send(new Rejection($data_email));

            // Le mail a été envoyé avec succès
            return response()->json([
                'message' => 'Participant rejeté avec succès et notification par e-mail envoyée.',
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            // Le mail n'a pas pu être envoyé
            Log::error('Erreur lors de l\'envoi du mail de rejet pour le participant ' . $participant->id . ': ' . $e->getMessage());

            return response()->json([
                'message' => 'Participant rejeté, mais l\'envoi de la notification par e-mail a échoué.',
                'status' => 'warning', // Un statut "warning" est plus approprié ici
                'error' => $e->getMessage(),
            ], 500); // Code de statut HTTP 500 pour indiquer une erreur serveur
        }
    }

    public function acceptParticipant(Request $request, string $id): JsonResponse
    {
        $participant = Assistant::findOrFail($id);
        $participant->statut = 'Validé';
        $participant->save();

        $assistant_programmes = $participant->programmes()->pluck('programme_id')->toArray();

        $participant->programmes()->sync($assistant_programmes);

        $programmes = Programme::whereIn('id', $assistant_programmes)->pluck('title')->toArray();

        $data_email = [
            'nom' => $participant->nom,
            'titres' => implode(', ', $programmes),
            'formule' => $participant->formule,
        ];


        try {
            Mail::to($participant->email)->send(new Validation($data_email));

            // Le mail a été envoyé avec succès
            return response()->json([
                'message' => 'Participant validé avec succès et notification par e-mail envoyée.',
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            // Le mail n'a pas pu être envoyé
            Log::error('Erreur lors de l\'envoi du mail de rejet pour le participant ' . $participant->id . ': ' . $e->getMessage());

            return response()->json([
                'message' => 'Participant validé, mais l\'envoi de la notification par e-mail a échoué.',
                'status' => 'warning', // Un statut "warning" est plus approprié ici
                'error' => $e->getMessage(),
            ], 500); // Code de statut HTTP 500 pour indiquer une erreur serveur
        }
    }


    public function update(Request $request, string $id)
    {
        //
    }

    public function sendMailParticipants(Request $request): JsonResponse
    {
        $validation = $request->validate([
            'message_mail' => 'required',
        ]);


        $participants = Assistant::where('statut', 'Valide')->get();

        $grouped = $participants->groupBy('email'); // regroupe par email

        foreach ($grouped as $email => $group) {

            // On prend le premier participant ayant cet email
            $participant = $group->first();

            $data_email = [
                'nom' => $participant->nom,
                'message_mail' => $request->message_mail
            ];

            try {
                Mail::to($email)->send(new NotificationParticipant($data_email));
            } catch (\Exception $e) {
                Log::error('Erreur mail ' . $email . ' : ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Notifications envoyées aux participants validés.',
            'status' => 'success',
        ]);
    }
}
