<?php

namespace App\Models;

use Database\Factories\DiagnosisFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Diagnosis extends Model
{
    /** @use HasFactory<DiagnosisFactory> */
    use HasFactory;

    protected $table = 'diagnoses';

    protected $fillable = ['icd10_code', 'description'];

    public function encounters(): BelongsToMany
    {
        return $this->belongsToMany(Encounter::class, 'encounter_diagnoses')
            ->using(EncounterDiagnosis::class)
            ->withPivot('is_primary')
            ->withTimestamps();
    }
}
