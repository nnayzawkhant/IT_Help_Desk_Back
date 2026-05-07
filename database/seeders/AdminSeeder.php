<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Auth\EmployeeUser;
use App\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Role
        $adminRole = Role::firstOrCreate([
            'title' => 'Admin'
        ]);

        // 2️⃣ Admin user
        $admin = EmployeeUser::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'employee_id' => 1,
                'title' => 'System Admin',
                'password' => bcrypt('password'), // ✅ bcrypt here
            ]
        );

        // 3️⃣ attach role
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);
    }
}
