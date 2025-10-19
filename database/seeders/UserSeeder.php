<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => "Imtiaz habib",
            'email' => "imtiaz_habib11@yahoo.com",
            'password' => "12345678",
            "role" => "Admin",
            "otp" => "123",
        ]);
    }
}
