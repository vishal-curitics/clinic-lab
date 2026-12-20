<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Diagnosis;

class DiagnosisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     private const CODES = [
        'E11.9' => 'Type 2 diabetes mellitus without complications',
        'I10' => 'Essential (primary) hypertension',
        'N18.3' => 'Chronic kidney disease, stage 3',
        'J44.9' => 'Chronic obstructive pulmonary disease, unspecified',
        'F32.9' => 'Major depressive disorder, single episode, unspecified',
        'E78.5' => 'Hyperlipidemia, unspecified',
        'I50.9' => 'Heart failure, unspecified',
        'Z00.00' => 'Encounter for general adult medical examination without abnormal findings',
    ];

    public function run(): void
    {
        foreach (self::CODES as $code => $description) {
            Diagnosis::query()->updateOrCreate(['icd10_code' => $code], ['description' => $description]);
        }
    }
}
