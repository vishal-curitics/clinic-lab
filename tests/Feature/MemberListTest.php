<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Encounter;
use App\Models\Member;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MemberListTest extends TestCase
{
    use DatabaseTransactions;

    public function test_the_member_list_loads_without_lazy_loading(): void
    {
        $tenant = Tenant::factory()->create();
        Member::factory()->count(5)->recycle($tenant)->has(Encounter::factory()->count(2))->create();

        // preventLazyLoading is on outside production, so a lazy load would throw and fail this request.
        $this->get(route('members.index'))->assertOk();
    }
}
