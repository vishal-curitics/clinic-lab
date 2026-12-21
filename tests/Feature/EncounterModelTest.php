<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\EncounterStatus;
use App\Models\Diagnosis;
use App\Models\Encounter;
use App\Models\Member;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EncounterModelTest extends TestCase
{
    use DatabaseTransactions;

    public function test_status_is_cast_to_the_enum(): void
    {
        $encounter = Encounter::factory()->completed()->create();

        $this->assertSame(EncounterStatus::Completed, $encounter->fresh()->status);
    }

    public function test_the_date_range_scope_is_inclusive_on_both_ends(): void
    {
        $tenant = Tenant::factory()->create();
        $member = Member::factory()->for($tenant)->create();

        foreach (['2026-02-28', '2026-03-01', '2026-03-31', '2026-04-01'] as $serviceDate) {
            Encounter::factory()->for($tenant)->for($member)->create(['service_date' => $serviceDate]);
        }

        $count = Encounter::query()
            ->forDateRange(Carbon::parse('2026-03-01'), Carbon::parse('2026-03-31'))
            ->count();

        $this->assertSame(2, $count);
    }

    public function test_pivot_data_is_stored_on_encounter_diagnoses(): void
    {
        $encounter = Encounter::factory()->create();
        $diabetes = Diagnosis::factory()->create(['icd10_code' => 'E11.9']);

        $encounter->diagnoses()->attach($diabetes->id, ['is_primary' => true]);

        $this->assertTrue($encounter->diagnoses()->first()->pivot->is_primary);
    }

    public function test_diagnosis_links_are_reachable_through_encounters(): void
    {
        $tenant = Tenant::factory()->create();
        $member = Member::factory()->for($tenant)->create();
        $diagnoses = Diagnosis::factory()->count(2)->create();

        Encounter::factory()
            ->count(2)
            ->for($tenant)
            ->for($member)
            ->create()
            ->each(function (Encounter $encounter) use ($diagnoses): void {
                $encounter->diagnoses()->attach($diagnoses->pluck('id')->all());
            });

        $this->assertSame(4, $member->encounterDiagnoses()->count());
    }

    public function test_a_member_and_its_encounters_share_a_tenant(): void
    {
        $tenant = Tenant::factory()->create();

        // recycle(): every nested Tenant::factory() (member, encounters, providers) reuses $tenant
        $member = Member::factory()
            ->recycle($tenant)
            ->has(Encounter::factory()->count(3))
            ->create();

        $this->assertSame($tenant->id, $member->tenant_id);
        $this->assertCount(3, $member->encounters);

        foreach ($member->encounters as $encounter) {
            $this->assertSame($tenant->id, $encounter->tenant_id);
        }
    }

    public function test_the_mrn_is_normalized_on_save(): void
    {
        $member = Member::factory()->create(['mrn' => ' mrn-00042 ']);

        $this->assertSame('MRN-00042', $member->fresh()->mrn);
    }
}
