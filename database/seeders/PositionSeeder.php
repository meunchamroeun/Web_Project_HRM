<?php

namespace Database\Seeders;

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
        // Ensure departments exist first
        if (Department::count() == 0) {
            $this->call(DepartmentSeeder::class);
        }

        $positions = [
            [
                'position_title' => 'Software Engineer',
                'description' => 'Responsible for developing and maintaining software applications.',
                'level' => 'Senior',
                'department_id' => Department::first()->department_id,
                'is_managerial' => false,
            ],
            [
                'position_title' => 'Team Lead',
                'description' => 'Leads a team of developers and coordinates project activities.',
                'level' => 'Lead',
                'department_id' => Department::first()->department_id,
                'is_managerial' => true,
            ],
            [
                'position_title' => 'HR Manager',
                'description' => 'Manages human resources operations and personnel matters.',
                'level' => 'Manager',
                'department_id' => Department::where('department_name', 'Human Resources')->first()?->department_id ?? Department::first()->department_id,
                'is_managerial' => true,
            ],
            [
                'position_title' => 'Accountant',
                'description' => 'Handles financial records and accounting operations.',
                'level' => 'Senior',
                'department_id' => Department::where('department_name', 'Finance')->first()?->department_id ?? Department::first()->department_id,
                'is_managerial' => false,
            ],
            [
                'position_title' => 'Marketing Specialist',
                'description' => 'Develops and executes marketing strategies.',
                'level' => 'Mid-Level',
                'department_id' => Department::where('department_name', 'Marketing')->first()?->department_id ?? Department::first()->department_id,
                'is_managerial' => false,
            ],
        ];

        foreach ($positions as $position) {
            Position::create($position);
        }
    }
}