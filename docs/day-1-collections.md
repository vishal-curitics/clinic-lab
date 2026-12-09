// members.Where(m => m.Age >= 65).Count()
$patients->where('age', '>=', 65)->count();

// members.Where(m => m.RiskScore >= 2).OrderByDescending(m => m.RiskScore).Select(m => m.Name).Take(5)
$patients->filter(fn (array $p): bool => $p['risk_score'] >= 2.0)
    ->sortByDesc('risk_score')
    ->pluck('name')
    ->take(5)
    ->values();

// members.GroupBy(m => m.Plan).Select(g => new { Plan = g.Key, Count = g.Count(), AvgRisk = g.Average(x => x.RiskScore) })
$patients->groupBy('plan')->map(fn ($group): array => [
    'count' => $group->count(),
    'avg_risk' => round($group->avg('risk_score'), 3),
]);

// members.Sum(m => m.OpenGaps)
$patients->sum('open_gaps');

// TODO: members split into seniors (>= 65) and the rest. Hint: partition()
// TODO: a dictionary id => name. Hint: pluck('name', 'id')
// TODO: the oldest patient on Medicaid, or null. Hint: where()->sortByDesc()->first()