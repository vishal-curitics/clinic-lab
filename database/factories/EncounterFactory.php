<?php

namespace Database\Factories;

use App\Enums\EncounterStatus;
use App\Models\Encounter;
use App\Models\Member;
use App\Models\Provider;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
/**
 * @extends Factory<Encounter>
 */
class EncounterFactory extends Factory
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
            'member_id' => fn (array $attributes) => Member::factory()->state(['tenant_id' => $attributes['tenant_id']]),
            'provider_id' => fn (array $attributes) => Provider::factory()->state(['tenant_id' => $attributes['tenant_id']]),
            'service_date' => fake()->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'status' => EncounterStatus::Scheduled,
            'type' => fake()->randomElement(['office_visit', 'telehealth', 'home_visit']), // use the reference's 3 types
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (): array => ['status' => EncounterStatus::Completed]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (): array => ['status' => EncounterStatus::Cancelled]);
    }
}
