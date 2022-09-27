<?php

namespace Database\Seeders;

use App\Constants\Constants;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = \App\Models\User::factory()->create([
            'name' => 'User 1',
            'email' => 'test@example.com',
            'phone_no' => 00000000000,
            'role' => Constants::USER,
            'is_active' => true,
            'password' => 'password'
        ]);

        $superadmin = \App\Models\User::factory()->create([
            'name' => 'SuperAdmin',
            'email' => 'superadmin@example.com',
            'phone_no' => 00000000002,
            'role' => Constants::ADMIN,
            'is_active' => true,
            'password' => 'password'
        ]);

        $subadmin = \App\Models\User::factory()->create([
            'name' => 'SubAdmin 1',
            'email' => 'subadmin1@example.com',
            'phone_no' => 00000000003,
            'role' => Constants::SUB_ADMIN,
            'is_active' => true,
            'password' => 'password'
        ]);
    }
}
