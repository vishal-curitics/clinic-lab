<?php

namespace Tests\Feature;


use App\Models\Member;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use DatabaseTransactions;

    private Tenant $tenantA;

    private Tenant $tenantB;

    private User $userA;

    private Member $memberA;

    private Member $memberB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenantA = Tenant::factory()->create();
        $this->tenantB = Tenant::factory()->create();
        $this->userA = User::factory()->for($this->tenantA)->create();

        // Created before anyone signs in, so the tenant hook keeps the factory's tenant_id.
        $this->memberA = Member::factory()->for($this->tenantA)->create();
        $this->memberB = Member::factory()->for($this->tenantB)->create();
    }

    public function test_it_lists_only_members_of_the_users_tenant(): void
    {
        $this->actingAs($this->userA);

        $this->assertSame([$this->memberA->id], Member::pluck('id')->all());
    }

    public function test_it_cannot_find_another_tenants_member_by_id(): void
    {
        $this->actingAs($this->userA);

        $this->assertNull(Member::find($this->memberB->id));
    }

    public function test_it_cannot_update_another_tenants_member(): void
    {
        $this->actingAs($this->userA);

        $affected = Member::whereKey($this->memberB->id)->update(['last_name' => 'Hacked']);

        $this->assertSame(0, $affected);
        $this->assertNotSame('Hacked', $this->memberB->fresh()->last_name);
    }

    public function test_it_cannot_delete_another_tenants_member(): void
    {
        // TODO: same shape as update, with ->delete(); assertModelExists($this->memberB).
        $this->actingAs($this->userA);
        $affected = Member::whereKey($this->memberB->id)->delete();
        $this->assertSame(0, $affected);
        $this->assertModelExists($this->memberB);
        $this->assertNotSoftDeleted($this->memberB);

    }

    public function test_it_returns_404_for_another_tenants_member_over_http(): void
    {
        // TODO: actingAs userA, $this->get(route('members.show', $this->memberB))->assertNotFound();
        // (route() uses the member's uuid, its route key since week 1 Day 4; a URL with the numeric id would 404 for any member.)
        $this->actingAs($this->userA);
        $this->get(route('members.show', $this->memberA))->assertOk();
        $this->get(route('members.show', $this->memberB))->assertNotFound();
    }

    public function test_it_forces_the_users_tenant_on_create(): void
    {
        // TODO: actingAs userA, Member::factory()->create(['tenant_id' => $this->tenantB->id]),
        // then assertSame($this->tenantA->id, $member->tenant_id).
        $this->actingAs($this->userA);
        $member = Member::factory()->create(['tenant_id' => $this->tenantB->id]);
        $this->assertSame($this->tenantA->id, $member->tenant_id);
    }

    public function test_a_super_admin_sees_every_tenant(): void
    {
        $superAdmin = User::factory()->create([
            'tenant_id' => $this->tenantA->id,
            'is_super_admin' => true,
        ]);

        $this->actingAs($superAdmin);

        $ids = Member::pluck('id')->all();

        $this->assertContains($this->memberA->id, $ids);
        $this->assertContains($this->memberB->id, $ids);
    }
}
