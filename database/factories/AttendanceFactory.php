<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\Guardian;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition()
    {
        $child = Child::factory()->create();
        $guardian = $child->guardians()->first() ?? Guardian::factory()->create();

        return [
            'child_id' => $child->id,
            'date' => $this->faker->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'check_in' => $this->faker->time('H:i:s', '08:00:00'),
            'check_out' => $this->faker->time('H:i:s', '15:00:00'),
            'checked_by' => $guardian->national_id,
            'status' => $this->faker->randomElement(['present', 'checked_out', 'absent']),
        ];
    }
}
