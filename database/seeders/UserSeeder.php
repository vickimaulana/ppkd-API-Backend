<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Htpp\Request;
use Illuminate\Support\Facades\Validator;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Viki',
                'email' => 'viki@gmail.com',
                'password' => 'admin123',
            ],
            [
                'name' => 'Lana',
                'email' => 'lana@gmail.com',
                'password' => 'admin123',
            ],
            [
                'name' => 'Iki',
                'email' => 'iki@gmail.com',
                'password' => 'admin123',
            ],
            [
                'name' => 'kivi',
                'email' => 'kikiv@gmail.com',
                'password' => 'admin123',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin123',
            ],
        ];
        User::insert($users);
    }
}
