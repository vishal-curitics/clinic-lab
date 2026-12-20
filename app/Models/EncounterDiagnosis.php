<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class EncounterDiagnosis extends Pivot
{
    use HasFactory;

    protected $table = 'encounter_diagnoses';

    public $incrementing = true;

    protected $fillable = ['encounter_id', 'diagnosis_id', 'is_primary'];
    
    public function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    public function encounter(): BeolngsTo
    {
        return $this->belongsTo(Encounter::class);
    }

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(Diagnosis::class);
    }

}
