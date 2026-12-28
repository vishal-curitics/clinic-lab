<?php

namespace Tests\Feature;

use App\Models\Encounter;
use App\Models\Member;
use App\Models\Note;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use DatabaseTransactions;

    private Tenant $tenantA;

    private User $userA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenantA = Tenant::factory()->create();
        $this->userA = User::factory()->create([
            'tenant_id' => $this->tenantA->id,
            'is_super_admin' => false,
        ]);
    }

    public function test_a_note_comes_back_through_its_member(): void
    {
        $member = Member::factory()->create(['tenant_id' => $this->tenantA->id]);
        $this->actingAs($this->userA);

        $note = $member->notes()->create(['body' => 'Prefers morning calls.']);

        $this->assertSame([$note->id], $member->notes->pluck('id')->all());
    }

    public function test_it_stores_the_short_morph_name(): void
    {
        $member = Member::factory()->create(['tenant_id' => $this->tenantA->id]);
        $this->actingAs($this->userA);

        $note = $member->notes()->create(['body' => 'Prefers morning calls.']);

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'notable_type' => 'member',
            'notable_id' => $member->id,
        ]);
    }

    public function test_it_hides_notes_on_another_tenants_encounter(): void
    {
        // Created before sign-in, so it really belongs to tenant B.
        $tenantB = Tenant::factory()->create();
        $encounterB = Encounter::factory()->create(['tenant_id' => $tenantB->id]);
        $noteB = $encounterB->notes()->create(['body' => 'Coder query sent.']);

        $this->actingAs($this->userA);

        $this->assertModelExists($noteB);
        $this->assertNull(Note::find($noteB->id));
    }
}
