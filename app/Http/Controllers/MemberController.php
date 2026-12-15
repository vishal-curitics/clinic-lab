<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class MemberController extends Controller
{
    public function show(Member $member): JsonResponse
    {
        return response()->json([
            'uuid' => $member->uuid,
            'name' => $member->full_name,
            'status' => $member->status,
        ]);
    }
}
