<?php

namespace Database\Factories;

use App\Models\Child;
use App\Models\Guardian;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChildGuardianFactory extends Factory
{
    public function definition()
    {
        return [
            'child_id' => Child::factory(),
            'guardian_id' => Guardian::factory(),
            'relationship' => $this->faker->randomElement(['Parent', 'Grandparent', 'Aunt/Uncle', 'Sibling', 'Other']),
            'is_authorized' => $this->faker->boolean(90),
        ];
    }
}
