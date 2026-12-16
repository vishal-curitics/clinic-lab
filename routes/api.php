<?php

Route::get('/members/{member_id}', [
    MemberController::class,
    'show',
])->name('api.members.show');
Route::resource('providers', ProviderController::class);

Route::get(
    '/members/{member}/risk-score',
    [RiskScoreController::class, 'show']
)->name('members.risk-score');

Route::get('health', function (): JsonResponse {
    DB::select('select 1');

    return response()->json([
        'status' => 'ok',
        'time' => now()->toIso8601String(),
    ]);
})->name('api.health');
