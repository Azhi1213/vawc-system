<?php
// File: database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        User::create([
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'email' => 'vawc217@gmail.com',
            'password' => Hash::make('admin123'),
            'phone' => '+63 912 345 6789',
            'address' => 'Barangay Hall, Manila, Metro Manila',
            'role' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Barangay Official Users
        $officials = [
            [
                'first_name' => 'Juan',
                'last_name' => 'Santos',
                'email' => 'official@vawc.local',
                'phone' => '+63 912 345 6790',
                'address' => 'Barangay Hall, Manila, Metro Manila',
            ],
            [
                'first_name' => 'Maria',
                'last_name' => 'Cruz',
                'email' => 'maria.cruz@vawc.local',
                'phone' => '+63 912 345 6791',
                'address' => 'Barangay Hall, Manila, Metro Manila',
            ],
            [
                'first_name' => 'Pedro',
                'last_name' => 'Gonzales',
                'email' => 'pedro.gonzales@vawc.local',
                'phone' => '+63 912 345 6792',
                'address' => 'Barangay Hall, Manila, Metro Manila',
            ]
        ];

        foreach ($officials as $official) {
            User::create(array_merge($official, [
                'password' => Hash::make('official123'),
                'role' => 'barangay_official',
                'status' => 'active',
                'email_verified_at' => now(),
            ]));
        }

        // Create Test Resident Users
        $residents = [
            [
                'first_name' => 'Anna',
                'last_name' => 'Rodriguez',
                'email' => 'resident@vawc.local',
                'phone' => '+63 912 345 6793',
                'address' => 'Block 1 Lot 5, Barangay San Antonio, Manila',
            ],
            [
                'first_name' => 'Carlos',
                'last_name' => 'Mendoza',
                'email' => 'carlos.mendoza@vawc.local',
                'phone' => '+63 912 345 6794',
                'address' => 'Block 2 Lot 10, Barangay San Antonio, Manila',
            ],
            [
                'first_name' => 'Elena',
                'last_name' => 'Flores',
                'email' => 'elena.flores@vawc.local',
                'phone' => '+63 912 345 6795',
                'address' => 'Block 3 Lot 15, Barangay San Antonio, Manila',
            ],
            [
                'first_name' => 'Roberto',
                'last_name' => 'Dela Cruz',
                'email' => 'roberto.delacruz@vawc.local',
                'phone' => '+63 912 345 6796',
                'address' => 'Block 4 Lot 20, Barangay San Antonio, Manila',
            ],
            [
                'first_name' => 'Sofia',
                'last_name' => 'Reyes',
                'email' => 'sofia.reyes@vawc.local',
                'phone' => '+63 912 345 6797',
                'address' => 'Block 5 Lot 25, Barangay San Antonio, Manila',
            ]
        ];

        foreach ($residents as $resident) {
            User::create(array_merge($resident, [
                'password' => Hash::make('resident123'),
                'role' => 'resident',
                'status' => 'active',
                'email_verified_at' => now(),
            ]));
        }

        $this->command->info('Created ' . (1 + count($officials) + count($residents)) . ' users');
    }
}