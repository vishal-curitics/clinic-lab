<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\View\View;

final class MemberListController extends Controller
{
    public function __invoke(): View
    {
        $members = Member::query()
            ->with('tenant')
            ->withCount('encounters')
            ->withMax('encounters', 'service_date')
            ->orderBy('last_name')
            ->paginate(50);

        return view('members.index', ['members' => $members]);
    }
}
