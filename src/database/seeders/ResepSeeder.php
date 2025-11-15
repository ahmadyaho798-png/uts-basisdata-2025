<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $kunjunganId = DB::table('kunjungans')->value('id');
        $dokterId = DB::table('dokters')->value('id');

        DB::table('reseps')->insert([
            [
                'kunjungan_id' => $kunjunganId,
                'dokter_id' => $dokterId,
                'tanggal' => now()->toDateString(),
                'catatan' => 'Pasien diberikan obat anti nyeri dan antibiotik.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunjungan_id' => $kunjunganId,
                'dokter_id' => $dokterId,
                'tanggal' => now()->subDays(1)->toDateString(),
                'catatan' => 'Kontrol ulang dalam 7 hari.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
