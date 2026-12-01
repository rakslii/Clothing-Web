<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@voiddept.com'],
            [
                'name' => 'VOID ARCHIVE DIRECTOR',
                'phone' => '+62 812 0000 0001',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('VoidAdmin2026!'),
            ]
        );

        $elena = User::updateOrCreate(
            ['email' => 'elena@voiddept.com'],
            [
                'name' => 'Elena Vance',
                'phone' => '+62 813 8492 1020',
                'role' => 'customer',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $elena->id, 'label' => 'Atelier'],
            [
                'recipient_name' => 'Elena Vance',
                'phone' => '+62 813 8492 1020',
                'street_address' => 'Jl. Senopati No. 48, Kebayoran Baru',
                'city' => 'Jakarta Selatan',
                'state_province' => 'DKI Jakarta',
                'postal_code' => '12190',
                'country' => 'Indonesia',
                'is_default' => true,
            ]
        );

        $marcus = User::updateOrCreate(
            ['email' => 'marcus@voiddept.com'],
            [
                'name' => 'Marcus Thorne',
                'phone' => '+62 811 2904 7711',
                'role' => 'customer',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $marcus->id, 'label' => 'Residence'],
            [
                'recipient_name' => 'Marcus Thorne',
                'phone' => '+62 811 2904 7711',
                'street_address' => 'Jl. Dago Pakar Barat No. 12',
                'city' => 'Bandung',
                'state_province' => 'Jawa Barat',
                'postal_code' => '40198',
                'country' => 'Indonesia',
                'is_default' => true,
            ]
        );
    }
}
