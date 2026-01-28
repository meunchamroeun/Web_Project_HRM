<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Position;
use App\Models\Department;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = Department::all();

        if ($departments->isEmpty()) {
            $this->command->info('No departments found. Please seed departments first.');
            return;
        }

        $positions = [
            // Generic positions that can apply to multiple departments
            ['position_title' => 'Manager', 'description' => 'Department Manager', 'level' => 'Senior', 'is_managerial' => true],
            ['position_title' => 'Assistant Manager', 'description' => 'Assistant Department Manager', 'level' => 'Mid', 'is_managerial' => true],
            ['position_title' => 'Team Lead', 'description' => 'Team Leader', 'level' => 'Mid', 'is_managerial' => true],
            ['position_title' => 'Senior Officer', 'description' => 'Senior Level Officer', 'level' => 'Senior', 'is_managerial' => false],
            ['position_title' => 'Officer', 'description' => 'Mid Level Officer', 'level' => 'Mid', 'is_managerial' => false],
            ['position_title' => 'Junior Officer', 'description' => 'Entry Level Officer', 'level' => 'Junior', 'is_managerial' => false],
            ['position_title' => 'Intern', 'description' => 'Internship Position', 'level' => 'Entry', 'is_managerial' => false],
        ];

        foreach ($departments as $department) {
            foreach ($positions as $position) {
                Position::create([
                    'position_title' => $position['position_title'],
                    'description' => $position['description'] . ' - ' . $department->department_name,
                    'level' => $position['level'],
                    'department_id' => $department->department_id,
                    'is_managerial' => $position['is_managerial'],
                ]);
            }
        }

        $this->command->info('Positions seeded successfully!');
    }
}
