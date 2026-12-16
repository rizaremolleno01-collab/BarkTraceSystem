<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Department;
use App\Models\StudentEmployee;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sample Departments
        $cids = Department::firstOrCreate(
            ['department_id' => 'CIDS'],
            [
                'college'     => 'College of Information and Digital Sciences',
                'description' => 'IT and Computer Science Department',
            ]
        );

        $cabe = Department::firstOrCreate(
            ['department_id' => 'CABE'],
            [
                'college'     => 'College of Accountancy, Business and Entrepreneurship',
                'description' => 'Business Administration and Accountancy Department',
            ]
        );

        // 2. Default Admin User (Status 1 = Active)
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Super Admin',
                'email'    => 'admin@example.test',
                'password' => Hash::make('admin123'),
                'usertype' => 'admin',
                'role'     => 'admin',
                'phone'    => '0000000000',
                'address'  => 'System administrator',
                'status'   => 1,
            ]
        );
        $admin->forceFill([
            'role' => 'admin',
            'usertype' => 'admin',
            'name' => $admin->name ?: 'Super Admin',
            'email' => $admin->email ?: 'admin@example.test',
            'phone' => $admin->phone ?: '0000000000',
            'address' => $admin->address ?: 'System administrator',
        ])->save();

        StudentEmployee::firstOrCreate(
            ['userid' => $admin->userid],
            [
                'student_id'    => 'EMP-001',
                'name'          => 'Super',
                'last_name'     => 'Admin',
                'middlename'    => 'System',
                'department_id' => $cids->id,
            ]
        );

        // 3. Sample Employee User
        $emp = User::firstOrCreate(
            ['username' => 'employee1'],
            [
                'password' => Hash::make('password123'),
                'usertype' => 'employee',
                'role'     => 'user',
                'name'     => 'Maria Santos',
                'email'    => 'employee1@example.test',
                'phone'    => '0000000001',
                'address'  => 'Cebu City',
                'status'   => 1,
            ]
        );
        $emp->forceFill([
            'usertype' => 'employee',
            'role' => $emp->role ?: 'user',
            'name' => $emp->name ?: 'Maria Santos',
            'email' => $emp->email ?: 'employee1@example.test',
            'phone' => $emp->phone ?: '0000000001',
            'address' => $emp->address ?: 'Cebu City',
        ])->save();

        StudentEmployee::firstOrCreate(
            ['userid' => $emp->userid],
            [
                'student_id'    => 'EMP-101',
                'name'          => 'Maria',
                'last_name'     => 'Santos',
                'middlename'    => 'Reyes',
                'department_id' => $cids->id,
            ]
        );

        // 4. Sample Student User
        $student = User::firstOrCreate(
            ['username' => 'student1'],
            [
                'password' => Hash::make('password123'),
                'usertype' => 'student',
                'role'     => 'user',
                'name'     => 'Juan Dela Cruz',
                'email'    => 'student1@example.test',
                'phone'    => '0000000002',
                'address'  => 'Cebu City',
                'status'   => 1,
            ]
        );
        $student->forceFill([
            'usertype' => 'student',
            'role' => $student->role ?: 'user',
            'name' => $student->name ?: 'Juan Dela Cruz',
            'email' => $student->email ?: 'student1@example.test',
            'phone' => $student->phone ?: '0000000002',
            'address' => $student->address ?: 'Cebu City',
        ])->save();

        StudentEmployee::firstOrCreate(
            ['userid' => $student->userid],
            [
                'student_id'    => 'STU-2026-001',
                'name'          => 'Juan',
                'last_name'     => 'Dela Cruz',
                'middlename'    => 'Bautista',
                'department_id' => $cabe->id,
            ]
        );

        $this->call([
            DogSeeder::class,
            ImpoundRecordSeeder::class,
            AdoptionRequestSampleSeeder::class,
        ]);
    }
}
