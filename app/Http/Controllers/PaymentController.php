<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Mail\InscriptionAssistant;
use App\Models\Assistant;
use App\Models\Payment;
use App\Models\Programme;
use App\Services\StatistiqueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Kkiapay\Kkiapay;

class PaymentController extends Controller
{
    protected $kkiapay,$stats;

    public function __construct( StatistiqueService $stats)
    {
        $this->kkiapay = new Kkiapay(
            env('KKIAPAY_PUBLIC_KEY'),
            env('KKIAPAY_PRIVATE_KEY'),
            env('KKIAPAY_SECRET_KEY'),
            env('KKIAPAY_SANDBOX', true)
        );

        $this->stats = $stats;
    }
     

   
    public function index()
    {
        //
    }
    public function initializePayment(PaymentRequest $request): JsonResponse
    {
        $user = auth()->user();

        try {
            $transactionID = $request->transaction_id;
            $transaction = $this->kkiapay->verifyTransaction($transactionID);

            if ($transaction->status === 'SUCCESS') {
                Log::info('Payment successful: ' . json_encode($transaction));

                $transactionExist = Payment::where('transaction_id', $transactionID)->first();
                if ($transactionExist) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Le paiement a deja ete effectue',
                    ], JsonResponse::HTTP_CONFLICT);
                }

                // 1. Enregistrer le paiement
                $payment = new Payment();
                $payment->transaction_id = $transactionID;
                $payment->montant = $transaction->amount;
                $payment->email = $transaction->client->email;
                $payment->phone = $transaction->client->phone;
                $payment->name = $transaction->client->fullname;
                $payment->formule = $request->formule;
                $payment->statut = $transaction->status;
                $payment->save();

                // 2. Enregistrer l’assistant
                $assistant = new Assistant();
                $assistant->nom = $user->name;
                $assistant->profil = $request->profil;
                $assistant->email = $user->email;
                $assistant->telephone = $user->telephone;
                $assistant->formule = $request->formule;
                $assistant->payment_id = $payment->id;
                $assistant->edition = date('Y');
                $assistant->user_id = $user->id;
                $assistant->save();

                // 3. Associer les programmes sélectionnés
                $assistant->programmes()->sync($request->programme_ids);

                // 4. Récupérer les titres des programmes
                $programmes = Programme::whereIn('id', $request->programme_ids)->pluck('title')->toArray();


                 $this->stats->incrementParticipants();
                 $this->stats->incrementGratuitOuPayant($transaction->amount ?? 0);
                 $this->stats->addMontant($transaction->amount);

                // 5. Construire les données pour l’email
                $data_email = [
                    'nom' => $assistant->nom,
                    'email' => $assistant->email,
                    'telephone' => $assistant->telephone,
                    'titres' => implode(', ', $programmes), // plusieurs titres
                    'transaction_id' => $transactionID,
                    'formule' => $request->formule,
                    'edition' => $assistant->edition,
                ];

                Mail::to($assistant->email)->send(new InscriptionAssistant($data_email));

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
    public function store(Request $request)
    {
        //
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
