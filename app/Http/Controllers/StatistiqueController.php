<?php

namespace App\Http\Controllers;

use App\Services\StatistiqueService;
use Illuminate\Http\Request;

class StatistiqueController extends Controller
{
   public function statistiquesParticipants(StatistiqueService $stats)
{
    return response()->json([

        'data' => $stats->getStatistiques()
    ]);
}

}
