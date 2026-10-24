<?php

namespace App\Http\Controllers;

use App\Http\Resources\ListeVoteResource;
use App\Models\BlockedIp;
use App\Models\nominee;
use App\Models\ParametreVote;
use App\Models\vote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Kkiapay\Kkiapay;
use Illuminate\Support\Facades\Http;


class VoteController extends Controller
{
    protected $kkiapay;

    public function __construct()
    {
        $this->kkiapay = new Kkiapay(
            env('KKIAPAY_PUBLIC_KEY'),
            env('KKIAPAY_PRIVATE_KEY'),
            env('KKIAPAY_SECRET_KEY'),
            env('KKIAPAY_SANDBOX', true)
        );
    }
    public function freeVote($id, Request $request)
    {
        $request->validate([
            'browserId' => 'required|string',
            'captchaToken' => 'required|string',
        ]);

        //vote fermer

        return response()->json([
            'message' => 'Le vote est actuellement fermé.',
        ], 403);

        $recaptchaToken = $request->input('captchaToken');

        if (!$recaptchaToken) {
            Log::warning('Aucun token reCAPTCHA reçu');
            return response()->json([
                'status' => 'error',
                'message' => 'Captcha manquant'
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        // ✅ Vérification côté Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $recaptchaToken,
            'remoteip' => $request->ip(),
        ]);

        $verification = $response->json();

        Log::info('Résultat reCAPTCHA', $verification);

        // ✅ Vérification du résultat
        if (!isset($verification['success']) || !$verification['success']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Échec de la vérification reCAPTCHA',
                'errors' => $verification['error-codes'] ?? [],
            ], JsonResponse::HTTP_BAD_REQUEST);
        }

        //





        $ip = $request->ip();
        $browserId = $request->browserId;
        $userAgent = $request->header('User-Agent');

        Log::info('User-Agent: ' . $userAgent);

        // 1️⃣ Bloquer les bots connus par User-Agent
        $blockedAgents = ['Telegram', 'TelegramBot', 'curl', 'Postman'];
        foreach ($blockedAgents as $agent) {
            if ($userAgent && stripos($userAgent, $agent) !== false) {
                Log::warning('Bot détecté: ' . $ip . ' / UA: ' . $userAgent);
                return response()->json(['message' => 'Accès refusé'], 403);
            }
        }
        // 2️⃣ Vérifier si l'IP est temporairement bloquée
        $blocked = BlockedIp::where('ip_address', $ip)
            ->where('blocked_until', '>', now())
            ->first();

        if ($blocked) {
            return response()->json(['message' => 'Votre IP est temporairement bloquée.'], 403);
        }

        $existingVote = vote::where('nominee_id', $id)
            ->where('type', 'Gratuit')
            ->where('ip_address', request()->ip())
            ->where('browser_id', $browserId)
            ->first();

        if ($existingVote) {
            return response()->json([
                'message' => 'Vous avez déjà voté gratuitement pour ce candidat.'
            ], 400);
        }

        // 5️⃣ Vérifier si l'IP a voté trop de fois récemment (ex : 10 votes en 10 minutes)
        $recentVotes = vote::where('ip_address', $ip)
            ->where('type', 'Gratuit')
            ->where('created_at', '>=', now()->subMinutes(8))
            ->count();

        if ($recentVotes >= 5) { // seuil configurable
            BlockedIp::updateOrCreate(
                ['ip_address' => $ip],
                ['blocked_until' => now()->addHours(3)] // blocage 1 heure
            );
            Log::warning('IP temporairement bloquée pour abus: ' . $ip);
            return response()->json(['message' => 'Votre IP a été temporairement bloquée pour comportement suspect.'], 403);
        }

        vote::create([
            'nominee_id' => $id,
            'type' => 'Gratuit',
            'nombre' => 1,
            'statut' => 'SUCCESS',
            'ip_address' => request()->ip(),
            'browser_id' => $browserId,
        ]);

        $findNominer = nominee::find($id);
        $findNominer->increment('nombre_vote', 1);

        return response()->json([
            'message' => "Votre vote a été enregistré avec succès.",
        ]);
    }

    public function paymentVote(Request $request)
    {

        $request->validate([
            'nominee_id' => 'required|exists:nominees,id',
            //'phone' => 'nullable|string',
            'montant' => 'required|numeric',
            'transaction_id' => 'required|string|unique:votes,transaction_id',
            'nombre' => 'required|numeric',
        ]);


        return response()->json([
            'message' => 'Le vote est actuellement fermé.',
        ], 403);





        try {
            $transactionID = $request->transaction_id;
            $transaction = $this->kkiapay->verifyTransaction($transactionID);

            if ($transaction && $transaction->status === 'SUCCESS') {
                Log::info('Payment successful: ' . json_encode($transaction));

                $montant = $transaction->amount;
                $nombreVotesAttendus = $montant / 100;

                $transactionExist = vote::where('transaction_id', $request->transaction_id)->first();
                if ($transactionExist) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Le paiement a deja ete effectue',
                    ], JsonResponse::HTTP_OK);
                }

                vote::create([
                    'nominee_id' => $request->nominee_id,
                    'type' => 'Payant',
                    'nombre' => $nombreVotesAttendus,
                    'statut' => 'SUCCESS',
                    'phone' => $transaction->client->phone ?? null,
                    'montant' => $transaction->amount,
                  //  'ip_address' => $request->ip(),
                    'transaction_id' => $request->transaction_id,
                ]);

                $findNominer = nominee::find($request->nominee_id);
                $findNominer->increment('nombre_vote', $request->nombre);

                return response()->json([
                    'message' => "Paiement effectué et vote enregistré pour le nominé",
                ]);
                return response()->json([
                    'status' => true,
                    'message' => 'Paiement effectué avec succès! Merci pour votre participation!',
                ], JsonResponse::HTTP_OK);
            } else {
                Log::warning('Payment not successful: ' . json_encode($transaction));
                return response()->json([
                    'status' => false,
                    'message' => 'Le paiement a échoué ou est en attente. Veuillez réessayer.',
                ], JsonResponse::HTTP_BAD_REQUEST);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur s\'est produite lors de la vérification du paiement',
                'status' => 'error',
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function storeParametreVote(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'required|in:Activé,Désactivé',
        ]);

        $parametreVote = ParametreVote::updateOrCreate([
            'id' => 1,
        ], [
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'statut' => $request->statut,
        ]);


        return response()->json([
            'message' => 'Paramètre de vote sauvegardé avec succès',
            'data' => $parametreVote,
        ], JsonResponse::HTTP_CREATED);
    }

    public function getParametreVote()
    {
        $parametreVote = ParametreVote::first();

        return response()->json([
            'parametreVote' => $parametreVote,
        ], JsonResponse::HTTP_OK);
    }

    public function getListVote()
    {
        $votes = vote::with('nominee')->where('statut', 'SUCCESS')->get();

        return response()->json([
            'listevote' => ListeVoteResource::collection($votes),
        ], JsonResponse::HTTP_OK);
    }

    public function cancelVote($id)
    {
        $vote = vote::find($id);


        if (!$vote || $vote->statut === 'ANNULEE') {
            return response()->json([
                'message' => 'Vote deja annulé ou non trouvé',
            ], JsonResponse::HTTP_NOT_FOUND);
        }

        $vote->statut = 'ANNULEE';
        $vote->save();

        $findNominer = nominee::find($vote->nominee_id);
        $findNominer->decrement('nombre_vote', $vote->nombre);

        return response()->json([
            'message' => 'Vote annulé avec succès',
            'vote' => $vote,
        ], JsonResponse::HTTP_OK);
    }
}
