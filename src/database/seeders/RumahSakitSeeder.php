<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rumah_sakits')->insert([
            [
                'nama' => 'RS Harapan Kita',
                'alamat' => 'Jl. Merdeka No. 12',
                'kota' => 'Jakarta',
                'provinsi' => 'DKI Jakarta',
                'no_telepon' => '021-8899123',
                'email' => 'info@harapankita.com',
                'kontak_darurat' => '4444',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'RS Sehatin Bangsa',
                'alamat' => 'Jl. Bromo No. 55',
                'kota' => 'Bandung',
                'provinsi' => 'Jawa Barat',
                'no_telepon' => '022-777888',
                'email' => 'contact@sehatinbangsa.com',
                'kontak_darurat' => '3333',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'RS Medikal Delta',
                'alamat' => 'Jl. Rinjani No. 90',
                'kota' => 'Lombok',
                'provinsi' => 'Provinsi Nusa Tenggara Timur',
                'no_telepon' => '031-898989',
                'email' => 'info@Medikaldelta.com',
                'kontak_darurat' => '2222',
                'status' => 'Renovasi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

