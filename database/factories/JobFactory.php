<?php

namespace Database\Factories;
use App\Models\Employer;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' => Employer::factory(),
            'title'=>fake()->jobTitle(),
            'salary'=>fake()->randomElement(['R$ 50,000', 'R$ 100,000', 'R$ 150,000']),
            'location'=> 'remote',
            'schedule' => 'ful time',
            'url' => fake()->url(),
            'featured' => 'false'
        ];
    }
}
