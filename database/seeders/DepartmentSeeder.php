<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Human Resources',
                'code' => 'HR',
            ],
            [
                'name' => 'Information Technology',
                'code' => 'IT',
            ],
            [
                'name' => 'Operations',
                'code' => 'OPR',
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
            ],
            [
                'name' => 'Marketing',
                'code' => 'MKT',
            ],
        ];

        foreach ($departments as $department) {
            Department::create($department);
        }
    }
}
