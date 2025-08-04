<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        Role::create([
            'title' => 'Admin',
        ]);
        Role::create([
            'title' => 'Manager',

        ]);
        Role::create([
            'title' => 'Supervsr',

        ]);
        Role::create([
            'title' => 'Staffshe',

        ]);
        Role::create([
            'title' => 'Karyawan',

        ]);


        // Super Admin

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make("admin"),
            'role_id' => 1,
        ]);

        // staff

        $user = User::create([
            'name' => 'Manager',
            'email' => 'manager@gmail.com',
            'password' => Hash::make("manager"),
            'role_id' => 2,
        ]);

        $user = User::create([
        'name' => 'StaffShe',
        'email' => 'staffshe@gmail.com',
        'password' => Hash::make("staffshe"),
        'role_id' => 3,
        ]);

        $user = User::create([
            'name' => 'SuperVsr',
            'email' => 'supervsr@gmail.com',
            'password' => Hash::make("supervsr"),
            'role_id' => 4,
        ]);

        // Karyawan
        $user = User::create([
            'name' => 'karyawan',
            'email' => 'karyawan@gmail.com',
            'password' => Hash::make("karyawan"),
            'role_id' => 5,
        ]);

        $user = User::create([
            'name' => 'Logistik',
            'email' => 'logistik@gmail.com',
            'password' => Hash::make("123"),
            'role_id' => 6,
        ]);
    }
}
