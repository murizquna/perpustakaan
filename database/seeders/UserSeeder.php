<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::updateOrCreate(
            ['email' => 'admin@pens.ac.id'],
            [
                'name' => 'Bambang Sutrisno',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // PETUGAS
        User::updateOrCreate(
            ['email' => 'petugas1@pens.ac.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas2@pens.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        // USER
        $users = [
            [
                'name' => 'Andi Pratama',
                'email' => 'user1@pens.ac.id',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'user2@pens.ac.id',
            ],
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky@pens.ac.id',
            ],
            [
                'name' => 'Nadia Putri',
                'email' => 'nadia@pens.ac.id',
            ],
            [
                'name' => 'Fajar Setiawan',
                'email' => 'fajar@pens.ac.id',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                ]
            );
        }
    }
}