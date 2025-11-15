<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KunjunganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kunjungans')->insert([
            [
                'no_kunjungan'   => 'KJG-' . Str::upper(Str::random(6)),
                'pasien_id'      => 1,
                'dokter_id'      => 1,
                'poliklinik_id'  => 1,
                'tanggal'        => now()->toDateString(),
                'waktu'          => now()->format('H:i:s'),
                'jenis'          => 'rawat_jalan',
                'keluhan'        => 'Demam tinggi dan sakit kepala.',
                'diagnosa'       => 'Demam biasa.',
                'tindakan'       => 'Pemeriksaan fisik dan pemberian obat.',
                'status'         => 'selesai',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'no_kunjungan'   => 'KJG-' . Str::upper(Str::random(6)),
                'pasien_id'      => 2,
                'dokter_id'      => 2,
                'poliklinik_id'  => 2,
                'tanggal'        => now()->subDay()->toDateString(),
                'waktu'          => '10:30:00',
                'jenis'          => 'igd',
                'keluhan'        => 'Sesak napas.',
                'diagnosa'       => 'Asma akut.',
                'tindakan'       => 'Nebulizer dan observasi.',
                'status'         => 'selesai',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'no_kunjungan'   => 'KJG-' . Str::upper(Str::random(6)),
                'pasien_id'      => 3,
                'dokter_id'      => 1,
                'poliklinik_id'  => 3,
                'tanggal'        => now()->toDateString(),
                'waktu'          => '13:00:00',
                'jenis'          => 'rawat_inap',
                'keluhan'        => 'Nyeri dada.',
                'diagnosa'       => 'Pemeriksaan lanjutan diperlukan.',
                'tindakan'       => 'Rontgen dada.',
                'status'         => 'selesai',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}
