<?php

namespace Database\Factories;

use App\Models\Position;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class PositionFactory extends Factory
{
    protected $model = Position::class;

    public function definition(): array
    {
        return [
            'position_title' => $this->faker->jobTitle,
            'description' => $this->faker->paragraph,
            'level' => $this->faker->randomElement(['Junior', 'Mid-Level', 'Senior', 'Lead', 'Manager', 'Director']),
            'department_id' => function () {
                return Department::first()?->department_id ?? Department::factory()->create()->department_id;
            },
            'is_managerial' => $this->faker->boolean(20), // 20% chance of being managerial
        ];
    }
}