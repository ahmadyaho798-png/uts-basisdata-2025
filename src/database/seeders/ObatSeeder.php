<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('obats')->insert([
            [
                'nama' => 'Paracetamol',
                'bentuk' => 'Tablet',
                'dosis' => '500 mg',
                'expired_at' => '2026-01-10',
                'keterangan' => 'Obat penurun demam dan pereda nyeri.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Amoxicillin',
                'bentuk' => 'Kapsul',
                'dosis' => '250 mg',
                'expired_at' => '2025-08-17',
                'keterangan' => 'Antibiotik untuk infeksi bakteri.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ibuprofen',
                'bentuk' => 'Tablet',
                'dosis' => '400 mg',
                'expired_at' => '2027-03-05',
                'keterangan' => 'Anti peradangan dan pereda nyeri.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Oralit',
                'bentuk' => 'Cair',
                'dosis' => '1 Sachet',
                'expired_at' => '2026-09-22',
                'keterangan' => 'Cairan elektrolit untuk dehidrasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
