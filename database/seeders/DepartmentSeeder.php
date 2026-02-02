<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['IT', 'Information Technology Department', 'Manages all IT infrastructure and software development'],
            ['HR', 'Human Resources Department', 'Handles recruitment, employee relations, and HR policies'],
            ['FIN', 'Finance Department', 'Manages financial operations and accounting'],
            ['MKT', 'Marketing Department', 'Handles marketing campaigns and brand promotion'],
            ['OPS', 'Operations Department', 'Oversees daily business operations'],
            ['SALES', 'Sales Department', 'Manages sales activities and customer relationships'],
            ['RND', 'Research & Development Department', 'Focuses on innovation and product development'],
            ['ADM', 'Administration Department', 'Handles administrative functions'],
        ];

        foreach ($departments as $index => $deptData) {
            DB::table('departments')->insert([
                'department_code' => $deptData[0],
                'department_name' => $deptData[1],
                'description'     => $deptData[2],
                'department_status' => 'active',
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
