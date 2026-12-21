<?php

namespace App\Http\Controllers\Pdf;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class EncounterSummaryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(int $encounter): JsonResponse
    {
        return response()->json([
            'encounter_id' => $encounter,
            'message' => 'Encounter summary requested',
        ]);
    }
}
