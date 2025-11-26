<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Practitioner;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VerificationLog>
 */
class VerificationLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $practitionersIds = Practitioner::pluck('id')->toArray();
        return [
            'practitioner_id' => $this->faker->randomElement($practitionersIds),
            'ip_address' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'is_valid' => $this->faker->boolean(),
            'verified_at' => $this->faker->dateTimeBetween('-1 years', 'now'),
        ];
    }
}
