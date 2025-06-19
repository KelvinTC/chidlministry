<?php

namespace Database\Factories;

use App\Models\Classes;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildFactory extends Factory
{
    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'date_of_birth' => $this->faker->dateTimeBetween('-18 years', '-2 years'),
            'class_id' => Classes::factory(),
//            'photo' => $this->faker->imageUrl(200, 200, 'children'),
//            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
