<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Operador',
                'email' => 'operador@prueba.com',
                'password' => bcrypt('1234567890'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
