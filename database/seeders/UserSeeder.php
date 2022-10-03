<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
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
        $users = User::factory()
                        ->count(2)
                        ->state(new Sequence(
                            [
                                'name' => 'User',
                                'email' => "user@example.com",
                                "role" => Constants::USER
                            ],
                            [
                                'name' => 'admin',
                                'email' => "superadmin@example.com",
                                'role' => Constants::ADMIN
                            ],
                        ))
                        ->create();
    }
}
