<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'TestUser1',
            'password' => Hash::make('123456'),
            'status' => 1
        ]);

        User::create([
            'name' => 'TestUser2',
            'password' => Hash::make('7891234'),
            'status' => 1 // if the user is inactive then 0 else active = 1
        ]);
    }
}
