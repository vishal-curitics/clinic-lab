<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Diagnosis;
use App\Models\Encounter;
use App\Models\Member;
use App\Models\Provider;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class ClinicLabSeeder extends Seeder
{
    public function run(): void
    {
        $diagnoses = Diagnosis::all(); // DiagnosisSeeder must run first

        Tenant::factory()->count(3)->create()->each(function (Tenant $tenant) use ($diagnoses): void {
            $providers = Provider::factory()->count(10)->for($tenant)->create();

            Member::factory()
                ->count(100)
                ->for($tenant)
                ->create()
                ->each(function (Member $member) use ($tenant, $providers, $diagnoses): void {
                    Encounter::factory()
                        ->count(fake()->numberBetween(1, 6))
                        ->for($tenant)
                        ->for($member)
                        ->state(fn (): array => ['provider_id' => $providers->random()->id])
                        ->create()
                        ->each(function (Encounter $encounter) use ($diagnoses): void {
                            // 1-3 distinct random diagnoses; the first one is primary, the rest are not.
                            $picked = $diagnoses->random(fake()->numberBetween(1, 3))->values();

                            $pivotRows = [];
                            foreach ($picked as $index => $diagnosis) {
                                $pivotRows[$diagnosis->id] = ['is_primary' => $index === 0];
                            }

                            $encounter->diagnoses()->attach($pivotRows);
                        });
                });
        });
    }
}
