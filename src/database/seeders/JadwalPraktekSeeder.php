<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalPraktekSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal_prakteks')->insert([
            [
                'dokter_id'      => 1,
                'poliklinik_id'  => 1,
                'hari'           => 'Senin',
                'jam_mulai'      => '08:00:00',
                'jam_selesai'    => '12:00:00',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'dokter_id'      => 1,
                'poliklinik_id'  => 1,
                'hari'           => 'Rabu',
                'jam_mulai'      => '13:00:00',
                'jam_selesai'    => '17:00:00',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'dokter_id'      => 2,
                'poliklinik_id'  => 2,
                'hari'           => 'Selasa',
                'jam_mulai'      => '09:00:00',
                'jam_selesai'    => '14:00:00',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'dokter_id'      => 3,
                'poliklinik_id'  => 3,
                'hari'           => 'Jumat',
                'jam_mulai'      => '08:30:00',
                'jam_selesai'    => '12:30:00',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
