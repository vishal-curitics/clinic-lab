<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Encounter;
use Illuminate\Support\Facades\Auth;

class EncounterObserver
{
    public function creating(Encounter $encounter): void
    {
        $encounter->created_by ??= Auth::id();
        $encounter->updated_by ??= Auth::id();
    }

    public function updating(Encounter $encounter): void
    {
        // Jobs have no user; keep the last known editor rather than blanking it.
        $encounter->updated_by = Auth::id() ?? $encounter->updated_by;
    }
}
