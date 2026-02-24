<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get departments
        $itDept = Department::where('code','IT')->first();
        $finDept = Department::where('code','FIN')->first();
        $hrDept = Department::where('code', 'HR')->first();
        $oprDept = Department::where('code','OPR')->first();
        $mktDept = Department::where('code','MKT')->first();

        // Admin
        $admin = User::create([
            'name'=> 'Admin User',
            'email'=> 'admin@example.com',
            'password'=> Hash::make('password'),
            'department_id'=> $itDept->id,
            'designation'=> 'System Administration',
        ]);
        $admin->assignRole('admin');

        // Create Finance Manager
        $finManager = User::create([
            'name' => 'Manager A',
            'email' => 'fin.manager@example.com',
            'password' => Hash::make('password'),
            'department_id'=> $finDept->id,
            'designation'=> 'Finance Manager',
        ]);
        $finManager->assignRole('manager');

        // Creater HR Manager
        $hrManager = User::create([
            'name' => 'Manager B',
            'email' => 'hr.manager@example.com',
            'password' => Hash::make('password'),
            'department_id'=> $hrDept->id,
            'designation'=> 'HR Manager',
        ]);
        $hrManager->assignRole('manager');
        
        // Creater Operations Manager
        $oprManager = User::create([
            'name' => 'Manager C',
            'email' => 'opr.manager@example.com',
            'password' => Hash::make('password'),
            'department_id'=> $oprDept->id,
            'designation'=> 'Operation Manager',
        ]);
        $oprManager->assignRole('manager');
        
        // Creater Marketing Manager
        $mktManager = User::create([
            'name' => 'Manager D',
            'email' => 'mkt.manager@example.com',
            'password' => Hash::make('password'),
            'department_id'=> $mktDept->id,
            'designation'=> 'Marketing Manager',
        ]);
        $mktManager->assignRole('manager');
        
        // Below here is the employee

        $hrEmployee = User::create([
            'name' => 'HR Employee',
            'email' => 'hr.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $hrDept->id,
            'designation'=> 'HR Clerk',
        ]);
        $hrEmployee->assignRole('employee');
        
        $oprEmployee = User::create([
            'name' => 'Operations Employee',
            'email' => 'opr.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $oprDept->id,
            'designation'=> 'Operation Technician',
        ]);
        $oprEmployee->assignRole('employee');
        
        $mktEmployee = User::create([
            'name' => 'Marketing Employee',
            'email' => 'mkt.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $mktDept->id,
            'designation'=> 'Marketing Officer',
        ]);
        $mktEmployee->assignRole('employee');
        
        $finEmployee = User::create([
            'name' => 'Finance Employee',
            'email' => 'fin.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $finDept->id,
            'designation'=> 'Financial Analyst',
        ]);
        $finEmployee->assignRole('employee');
        
        $extraEmployeeA = User::create([
            'name' => 'Employee A',
            'email' => 'finA.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $finDept->id,
            'designation'=> 'Payroll Officer',
        ]);
        $extraEmployeeA->assignRole('employee');

        $extraEmployeeB = User::create([
            'name' => 'Employee B',
            'email' => 'oprB.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $oprDept->id,
            'designation'=> 'Operational Supervisor',
        ]);
        $extraEmployeeB->assignRole('employee');

        $extraEmployeeC = User::create([
            'name' => 'Employee C',
            'email' => 'mktC.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $mktDept->id,
            'designation'=> 'Buyer 1',
        ]);
        $extraEmployeeC->assignRole('employee');

        $extraEmployeeD = User::create([
            'name' => 'Employee D',
            'email' => 'hrD.employee@example.com',
            'password' => Hash::make('password'),
            'department_id' => $hrDept->id,
            'designation'=> 'HR Clerk',
        ]);
        $extraEmployeeD->assignRole('employee');
    }
}
