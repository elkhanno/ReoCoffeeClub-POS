<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (PIN Admin: 123456)
        User::updateOrCreate(
            ['username' => 'admin_reo'],
            [
                'nama' => 'Owner Reo Club Coffee',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status_akun' => 'Aktif',
                'pin_otorisasi' => Hash::make('123456') // 6 digit PIN untuk otorisasi pembatalan
            ]
        );

        // 2. Akun Kasir (Sesuai nama tim di laporan)
        User::updateOrCreate(
            ['username' => 'kasir_yabes'],
            [
                'nama' => 'Yabes Persin',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
                'status_akun' => 'Aktif',
                'pin_otorisasi' => null
            ]
        );
    }
}