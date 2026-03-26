<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'firstName' => $this->faker->firstName(),
            'lastName' => $this->faker->lastName(),
            'age' => $this->faker->numberBetween(18, 100),
            'email' => $this->faker->unique()->safeEmail(),
            'numero_student' => $this->faker->unique()->numerify('STUDENT###'),
            'school_id' => $this->faker->numberBetween(1, 1000),
            'sector_id' => $this->faker->numberBetween(1, 1000),
            'created_at' => Carbon::now()->subDays(rand(0, 15)),
        ];
    }
}
