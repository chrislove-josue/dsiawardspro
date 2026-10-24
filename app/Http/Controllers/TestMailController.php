<?php

namespace App\Http\Controllers;

use App\Mail\SoumissionConfirmee;
use App\Models\Soumission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TestMailController extends Controller
{
    public function sendTestMail()
    {
        try {
            $projet = Soumission::find(1);
             Mail::to($projet->email)->send(new SoumissionConfirmee($projet));
            return response()->json([
                'success' => true,
                'message' => 'Mail envoyé avec succès d!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l’envoi du mail : ' . $e->getMessage()
            ]);
        }
    }
}
