<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil rumah sakit pertama untuk relasi (jika ada)
        $rumahSakitId = DB::table('rumah_sakits')->value('id');

        DB::table('dokters')->insert([
            [
                'nama' => 'Dr. Andi Pratama',
                'jenis_kelamin' => 'L',
                'spesialisasi' => 'Dokter Umum',
                'no_telepon' => '081234567890',
                'email' => 'andi.pratama@rs.com',
                'rumah_sakit_id' => $rumahSakitId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Siti Rahmawati',
                'jenis_kelamin' => 'P',
                'spesialisasi' => 'Penyakit Dalam',
                'no_telepon' => '081298765432',
                'email' => 'siti.rahmawati@rs.com',
                'rumah_sakit_id' => $rumahSakitId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Bayu Santoso',
                'jenis_kelamin' => 'L',
                'spesialisasi' => 'Anak',
                'no_telepon' => '081355557777',
                'email' => 'bayu.santoso@rs.com',
                'rumah_sakit_id' => $rumahSakitId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Dr. Lestari Widodo',
                'jenis_kelamin' => 'P',
                'spesialisasi' => 'Obgyn',
                'no_telepon' => '081222334455',
                'email' => 'lestari.widodo@rs.com',
                'rumah_sakit_id' => $rumahSakitId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
