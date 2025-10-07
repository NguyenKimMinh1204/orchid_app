<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
              'password' => bcrypt('123'),
        ]);
    }
}


// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use App\Models\User;
// use Orchid\Platform\Models\Role;
// use Illuminate\Support\Facades\Hash;

// class DatabaseSeeder extends Seeder
// {
//     public function run(): void
//     {
//         // Tạo admin user
//         $user = User::firstOrCreate(
//             ['email' => 'admin@admin.com'],
//             [
//                 'name' => 'Super Admin',
//                 'password' => Hash::make('admin'), // mật khẩu: admin
//             ]
//         );

//         // Gán quyền "Super Admin"
//         $role = Role::firstOrCreate(
//             ['slug' => 'super-admin'],
//             [
//                 'name' => 'Super Admin',
//                 'permissions' => [
//                     'platform.index' => true,
//                     '*' => true, // cho tất cả quyền
//                 ],
//             ]
//         );

//         $user->addRole($role);
//     }
// }
