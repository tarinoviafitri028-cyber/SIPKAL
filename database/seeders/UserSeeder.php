<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['username' => 'admin', 'password' => Hash::make('admin123'), 'nama_lengkap' => 'Administrator', 'role' => 'admin'],
            ['username' => 'hendra', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'Hendra', 'role' => 'operator'],
            ['username' => 'djatu', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'Djatu P', 'role' => 'operator'],
            ['username' => 'digdo', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'Digdo', 'role' => 'operator'],
            ['username' => 'rizki', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'Rizki K', 'role' => 'operator'],
            ['username' => 'djp', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'DJP', 'role' => 'operator'],
            ['username' => 'rz', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'RZ', 'role' => 'operator'],
            ['username' => 'kh', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'KH', 'role' => 'operator'],
            ['username' => 'rf', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'RF', 'role' => 'operator'],
            ['username' => 'hdr', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'HDR', 'role' => 'operator'],
            ['username' => 'dg', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'DG', 'role' => 'operator'],
            ['username' => 'kk', 'password' => Hash::make('operator123'), 'nama_lengkap' => 'KK', 'role' => 'operator'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
