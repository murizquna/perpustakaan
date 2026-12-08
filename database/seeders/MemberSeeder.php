<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'nama' => 'Andi Pratama',
                'nim' => '24001',
                'email' => 'user1@pens.ac.id',
                'nomor_telepon' => '081234567801',
                'alamat' => 'Surabaya',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Dewi Lestari',
                'nim' => '24002',
                'email' => 'user2@pens.ac.id',
                'nomor_telepon' => '081234567802',
                'alamat' => 'Sidoarjo',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Rizky Ramadhan',
                'nim' => '24003',
                'email' => 'rizky@pens.ac.id',
                'nomor_telepon' => '081234567803',
                'alamat' => 'Gresik',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Nadia Putri',
                'nim' => '24004',
                'email' => 'nadia@pens.ac.id',
                'nomor_telepon' => '081234567804',
                'alamat' => 'Mojokerto',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Fajar Setiawan',
                'nim' => '24005',
                'email' => 'fajar@pens.ac.id',
                'nomor_telepon' => '081234567805',
                'alamat' => 'Lamongan',
                'status' => 'aktif',
            ],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['nim' => $member['nim']],
                $member
            );
        }
    }
}