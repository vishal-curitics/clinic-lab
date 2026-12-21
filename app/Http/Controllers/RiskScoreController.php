<?php

namespace App\Http\Controllers;
use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Contracts\RiskScoreCalculator;

final class RiskScoreController extends Controller
{
    public function __construct(private RiskScoreCalculator $calculator) {}

    public function show(Member $member): JsonResponse
    {

        $score = $this->calculator->calculate($member->id);

        log::info('Member risk score calculated', [
            'member_id' => $member->id,
            'request_id' => request()->header('X-Request-Id'),
        ]);

        return response()->json([
            'application' => config('app.name'),
            'member' => [
                'uuid' => $member->uuid,
                'name' => $member->full_name,
                'status' => $member->status,
            ],
            'risk_score' => $score,
        ]);
    }
}
