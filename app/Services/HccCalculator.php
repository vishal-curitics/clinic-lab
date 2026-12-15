<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\RiskScoreCalculator;

final class HccCalculator implements RiskScoreCalculator
{
    public function calculate(int $memberId): float
    {
        return 1.25;
    }
}
