<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
                'name' => 'asyraaf',
                'phone_number' => '0987654321',
                'email' => 'asyraaf@gmail.com',
                'role' => 'technician',
                'password' => Hash::make('asyraaf123'),
                'created_at' => now(),
                'updated_at' => now(),
        ]);

    }
}
