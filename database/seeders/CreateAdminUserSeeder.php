<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/CreateAdminUserSeeder.php

    public function run(): void
    {
        // 1. Admin User Banayein
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Shubham pal',
                'password' => bcrypt('123456')
            ]
        );

        // 2. Role Banayein
        $role = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);

        // 3. Sari permissions database se uthayein
        $permissions = Permission::pluck('id', 'id')->all();

        // 4. Role ko saari permissions assign karein
        $role->syncPermissions($permissions);

        // 5. User ko role assign karein
        $user->assignRole([$role->id]);
    }
}
