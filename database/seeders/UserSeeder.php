<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Abood',
                'email' => 'Abood@example.com',
                'password' => '123456',
            ],
            [
                'name' => 'Sameer',
                'email' => 'Sameer@example.com',
                'password' => '123',
            ],
            [
                'name' => 'Tamer',
                'email' => 'Tamed@example.com',
                'password' => '123456',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}