<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\School;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\School>
 */
class SchoolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
      protected $model = School::class;
    public function definition(): array
    {
      
        return [
            'name' =>  ' OFPPT '. $this->faker->city ,
            'max' => $this->faker->numberBetween(100, 5000),
        ];
    }
}
