<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliklinikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('polikliniks')->insert([
            // Untuk RS Harapan Kita (id = 1)
            [
                'rumah_sakit_id' => 1,
                'nama' => 'Poliklinik Umum',
                'ruangan' => 'R-101',
                'lantai' => '1',
                'jam_buka' => '08:00',
                'jam_tutup' => '16:00',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rumah_sakit_id' => 1,
                'nama' => 'Poliklinik Gigi',
                'ruangan' => 'R-102',
                'lantai' => '1',
                'jam_buka' => '09:00',
                'jam_tutup' => '15:00',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Untuk RS Sehatin Bangsa (id = 2)
            [
                'rumah_sakit_id' => 2,
                'nama' => 'Poliklinik Anak',
                'ruangan' => 'R-201',
                'lantai' => '2',
                'jam_buka' => '08:00',
                'jam_tutup' => '14:00',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rumah_sakit_id' => 2,
                'nama' => 'Poliklinik Saraf',
                'ruangan' => 'R-202',
                'lantai' => '2',
                'jam_buka' => '10:00',
                'jam_tutup' => '17:00',
                'status' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Untuk RS Medikal Delta (id = 3)
            [
                'rumah_sakit_id' => 3,
                'nama' => 'Poliklinik Jantung',
                'ruangan' => 'R-301',
                'lantai' => '3',
                'jam_buka' => '09:00',
                'jam_tutup' => '16:00',
                'status' => 'Nonaktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
