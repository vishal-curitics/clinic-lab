<?php

use App\Http\Controllers\MemberListController;
use App\Http\Controllers\ProviderController;

use App\Http\Controllers\MemberController;
use App\Models\Member;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ping', function () {
    return ['ok' => true];
});

Route::get('/patients/{id}', function (int $id) {
    return [
        'patient_id' => $id,
    ];
})->whereNumber('id');

Route::get('/encounters/{encounter}/diagnoses/{code}', function (int $encounter, string $code) {
    return [
        'encounter_id' => $encounter,
        'diagnosis_code' => $code,
    ];
})->whereNumber('encounter');

Route::get('/reports/{year?}', function (?int $year = null) {
    return [
        'year' => $year ?? date('Y'),
    ];
})->whereNumber('year');

Route::get('members/{member:uuid}', function (Member $member) {
    return $member;
});
// Route::get('members/{id}', function(Member $member){
//     return $member;
// });

// Route::get('/encounters/{encounter}', function (Encounter $encounter) {
//     return $encounter;
// });
Route::resource('providers', ProviderController::class);

// Route::get(
//     '/encounters/{encounter}/summary',
//     EncounterSummaryController::class
// )->whereNumber('encounter')
//   ->name('encounters.summary');

Route::get('/configuration-demo', function () {

    abort_unless(app()->environment('local'), 404);

    return [
        'nppes_url' => config('services.nppes.base_url'),
        'stale_days' => config('services.nppes.stale_days'),
    ];
});
Route::get('/config-test', function () {

    abort_unless(app()->environment('local'), 404);

    return [
        'using_env' => env('APP_NAME'),
        'using_config' => config('app.name'),
    ];
});

Route::get('/members', MemberListController::class)->name('members.index');
Route::get('/members/{member}', [MemberController::class, 'show'])
    ->middleware('auth')
    ->name('members.show');
