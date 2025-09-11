<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek dulu biar tidak dobel
        if (!User::where('email', 'AdminNusaTripNow@gmail.com')->exists()) {
            User::create([
                'name' => 'Admin NUsa Trip Now',
                'email' => 'AdminNusaTripNow@gmail.com',
                'password' => Hash::make('admin123'), // password harus di-hash
                'role' => 'admin',
            ]);
        }
    }
}
