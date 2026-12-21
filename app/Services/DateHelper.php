<?php

declare(strict_types=1);

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/** One place for display formats, mirroring CM's App\Services\DateHelper. */
final class DateHelper
{
    public static function formatDate(CarbonInterface|string|null $date): ?string
    {
        if ($date === null || $date === '') {
            return null;
        }

        return Carbon::parse($date)->format('m/d/Y');
    }
}
