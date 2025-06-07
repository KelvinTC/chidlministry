<?php

namespace Database\Factories;

use App\Models\Classes;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassesFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Classes::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['A', 'B', 'C']) . $this->faker->numberBetween(1, 6),
            'grade_level' => 'Grade ' . $this->faker->numberBetween(1, 6),
            'teacher_id' => Teacher::factory(),
        ];
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterCreating(function (Classes $class) {
            // You can add additional logic after class creation if needed
        });
    }
}
