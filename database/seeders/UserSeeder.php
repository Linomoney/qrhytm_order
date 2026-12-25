<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seeder akun Owner dan 3 Staf Bar Warkop Rindang Teduh.
     */
    public function run(): void
    {
        // Akun Owner
        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Owner Warkop Rindang Teduh',
                'email' => 'owner@rindangteduh.local',
                'password' => Hash::make('owner123'),
                'role' => User::ROLE_OWNER,
                'shift' => null,
                'outlet_name' => 'Warkop Rindang Teduh',
            ]
        );

        // 3 Akun Staf Bar (login menggunakan ID Karyawan + PIN 6 digit)
        $staffs = [
            ['username' => 'STF001', 'name' => 'Budi (Barista)',   'shift' => 'Pagi (08:00 - 16:00)'],
            ['username' => 'STF002', 'name' => 'Siti (Barista)',   'shift' => 'Sore (15:00 - 23:00)'],
            ['username' => 'STF003', 'name' => 'Andi (Dapur/Bar)', 'shift' => 'Sore (15:00 - 23:00)'],
        ];

        foreach ($staffs as $staff) {
            User::updateOrCreate(
                ['username' => $staff['username']],
                [
                    'name' => $staff['name'],
                    'email' => strtolower($staff['username']) . '@rindangteduh.local',
                    'password' => Hash::make('123456'), // PIN default 6 digit untuk dev
                    'role' => User::ROLE_STAFF,
                    'shift' => $staff['shift'],
                    'outlet_name' => 'Warkop Rindang Teduh',
                ]
            );
        }
    }
}

