<?php

namespace Tests\Feature;

use App\Models\Encounter;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EncounterObserverTest extends TestCase
{
    use DatabaseTransactions;

    private User $userX;

    private User $userY;

    protected function setUp(): void
    {
        parent::setUp();

        $tenant = Tenant::factory()->create();
        $attributes = ['tenant_id' => $tenant->id, 'is_super_admin' => false];

        $this->userX = User::factory()->create($attributes);
        $this->userY = User::factory()->create($attributes);
    }

    public function test_creating_stamps_both_columns(): void
    {
        $this->actingAs($this->userX);

        $encounter = Encounter::factory()->create()->fresh();

        $this->assertSame($this->userX->id, $encounter->created_by);
        $this->assertSame($this->userX->id, $encounter->updated_by);
    }

    public function test_updating_stamps_only_updated_by(): void
    {
        $this->actingAs($this->userX);
        $encounter = Encounter::factory()->create();

        $this->actingAs($this->userY);
        $this->travel(1)->minutes(); // so touch() really changes updated_at
        $encounter->touch();

        $encounter = $encounter->fresh();
        $this->assertSame($this->userX->id, $encounter->created_by);
        $this->assertSame($this->userY->id, $encounter->updated_by);
    }

    public function test_mass_updates_do_not_stamp_updated_by(): void
    {
        $this->actingAs($this->userX);
        $encounter = Encounter::factory()->create();

        $this->actingAs($this->userY);
        $affected = Encounter::whereKey($encounter->id)->update(['updated_at' => now()->addHour()]);

        $this->assertSame(1, $affected);
        $this->assertSame($this->userX->id, $encounter->fresh()->updated_by);
    }
}
