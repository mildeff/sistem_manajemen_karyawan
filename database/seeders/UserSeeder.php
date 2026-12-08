<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@local.test'],
            [
                'name' => 'Admin',
                'nip' => '000001',
                'password' => Hash::make('password'),
                'status' => '1',
                'status_blokir' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'karyawan@local.test'],
            [
                'name' => 'Karyawan Satu',
                'nip' => '000002',
                'password' => Hash::make('password'),
                'status' => '1',
                'status_blokir' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
