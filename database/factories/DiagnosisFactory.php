<?php

namespace Database\Factories;

use App\Models\Diagnosis;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Diagnosis>
 */
class DiagnosisFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'icd10_code' => fake()->unique()->regexify('[A-Z][0-9]{2}\.[0-9]{1,2}'), // e.g. K21.9
            'description' => ucfirst(fake()->words(4, true)),
        ];
    }
}
