<?php

namespace App\Models;

use App\Enums\EncounterStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Note;
use App\Models\Concerns\BelongsToTenant;
use App\Observers\EncounterObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy(EncounterObserver::class)]
class Encounter extends Model
{
    use BelongsToTenant;
    use HasFactory;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = ['member_id', 'provider_id', 'service_date', 'status', 'type'];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'status' => EncounterStatus::class,
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function diagnoses(): BelongsToMany
    {
        return $this->belongsToMany(Diagnosis::class, 'encounter_diagnoses')
            ->using(EncounterDiagnosis::class)
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    /** Inclusive on both ends: a visit on the last day of the range counts. */
    public function scopeForDateRange(Builder $query, CarbonInterface $from, CarbonInterface $to): Builder
    {
        // TODO: whereBetween on the table-qualified service_date, using toDateString()
        return $query->whereBetween('service_date', [$from->toDateString(), $to->toDateString()]);
    }
    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }
}
