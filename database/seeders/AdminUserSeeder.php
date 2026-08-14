<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat admin user dengan password yang di-hash
        User::create([
            'name' => 'Admin AOWASIANGKO',
            'email' => 'admin@aowasiangko.id',
            'password' => Hash::make('aowasiangko2027'),
            'email_verified_at' => now(),
        ]);
    }
}
