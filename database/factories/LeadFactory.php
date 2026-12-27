<?php

namespace Database\Factories;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lead>
 */
class LeadFactory extends Factory
{
    public function definition(): array
    {
        $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang'];

        return [
            'user_id' => User::factory(),
            'company_name' => 'PT '.fake()->company(),
            'contact_person' => fake()->name(),
            'phone' => '08'.fake()->numerify('1#########'),
            'email' => fake()->optional(0.75)->companyEmail(),
            'city' => fake()->randomElement($cities),
            'source' => fake()->randomElement(LeadSource::cases()),
            'status' => fake()->randomElement(LeadStatus::cases()),
            'estimated_value' => fake()->numberBetween(5, 150) * 1_000_000,
            'next_follow_up' => fake()->optional(0.7)->dateTimeBetween('-3 days', '+7 days'),
            'notes' => fake()->optional(0.5)->sentence(),
        ];
    }
}
