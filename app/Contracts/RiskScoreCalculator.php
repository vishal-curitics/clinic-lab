<?php

declare(strict_types=1);

namespace App\Contracts;

interface RiskScoreCalculator
{
    public function calculate(int $data): float;
}
