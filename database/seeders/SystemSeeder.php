<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Departments
        $depts = ['Human Resources', 'IT Department', 'Operations', 'Finance'];
        foreach ($depts as $name) {
            Department::create(['name' => $name]);
        }

        // 2. Positions
        $pos1 = Position::create(['position_name' => 'HR Manager', 'salary_rate' => 35000, 'allowance' => 5000]);
        $pos2 = Position::create(['position_name' => 'Software Engineer', 'salary_rate' => 45000, 'allowance' => 3000]);
        $pos3 = Position::create(['position_name' => 'Operations Supervisor', 'salary_rate' => 30000, 'allowance' => 4000]);
        $pos4 = Position::create(['position_name' => 'Junior Accountant', 'salary_rate' => 25000, 'allowance' => 2000]);

        // 3. Employees
        $e1 = Employee::create([
            'first_name' => 'John', 'last_name' => 'Doe', 'gender' => 'Male', 
            'birthdate' => '1990-05-15', 'email' => 'john@example.com', 
            'department_id' => 1, 'position_id' => 1, 'status' => 'Regular'
        ]);

        $e2 = Employee::create([
            'first_name' => 'Jane', 'last_name' => 'Smith', 'gender' => 'Female', 
            'birthdate' => '1995-08-20', 'email' => 'jane@example.com', 
            'department_id' => 2, 'position_id' => 2, 'status' => 'Probationary'
        ]);

        $e3 = Employee::create([
            'first_name' => 'Michael', 'last_name' => 'Brown', 'gender' => 'Male', 
            'birthdate' => '1988-12-10', 'email' => 'michael@example.com', 
            'department_id' => 3, 'position_id' => 3, 'status' => 'Regular'
        ]);

        $e4 = Employee::create([
            'first_name' => 'Sarah', 'last_name' => 'Wilson', 'gender' => 'Female', 
            'birthdate' => '1992-03-25', 'email' => 'sarah@example.com', 
            'department_id' => 4, 'position_id' => 4, 'status' => 'Probationary'
        ]);

        // 4. Users
        // Create Super Administrator
        User::create([
            'username' => 'superadmin',
            'password' => Hash::make('admin123'),
            'role' => 'superadmin'
        ]);

        // Create Administrator
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Create a test employee user
        User::create([
            'employee_id' => $e1->id,
            'username' => 'john_doe',
            'password' => Hash::make('password123'),
            'role' => 'employee'
        ]);

        User::create([
            'employee_id' => $e2->id,
            'username' => 'jane_smith',
            'password' => Hash::make('password123'),
            'role' => 'employee'
        ]);

        // 5. Attendance (for Analytics)
        // Jane Smith (Perfect attendance for recommendation)
        for ($i = 0; $i < 10; $i++) {
            Attendance::create([
                'employee_id' => $e2->id,
                'date' => Carbon::now()->subDays($i)->format('Y-m-d'),
                'status' => 'Present'
            ]);
        }

        // Sarah Wilson (Many lates for disciplinary warning)
        for ($i = 0; $i < 6; $i++) {
            Attendance::create([
                'employee_id' => $e4->id,
                'date' => Carbon::now()->subDays($i)->format('Y-m-d'),
                'status' => 'Late'
            ]);
        }
    }
}
