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
    private const DISPLAY_TIMEZONE = 'America/New_York';

    public static function formatDateTime(?CarbonInterface $date): string
    {
        return $date?->copy()->setTimezone(self::DISPLAY_TIMEZONE)->format('m/d/Y g:i A') ?? '—';
    }

}
