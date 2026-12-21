<?php

namespace Database\Factories;

use App\Enums\MemberStatus;
use App\Models\Member;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'mrn' => fake()->unique()->numerify('MRN-######'),
            'dob' => fake()->dateTimeBetween('-90 years', '-18 years')->format('Y-m-d'),
            'status' => MemberStatus::Active,   // match the case name in your enum
            'meta' => ['language' => 'en'],
        ];
    }

    public function deceased(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MemberStatus::DECEASED,
        ]);
    }

    public function spanishSpeaking(): static
    {
        return $this->state(fn (array $attributes) => [
            'meta' => [
                'language' => 'es',
                'interpreter' => true,
            ],
        ]);
    }
}
