<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pasiens')->insert([
            [
                'nama' => 'Ahmad Dani',
                'tanggal_lahir' => '1992-03-15',
                'jenis_kelamin' => 'L',
                'no_telepon' => '0812-1234-5678',
                'email' => 'ahmad.dani@mail.com',
                'alamat' => 'Jl. Mawar No. 20, Jakarta',
                'gol_darah' => 'A',
                'riwayat_penyakit' => 'Riwayat asmanya kambuh jika cuaca dingin.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Chandra Budiman',
                'tanggal_lahir' => '1998-07-30',
                'jenis_kelamin' => 'P',
                'no_telepon' => '0813-9876-5432',
                'email' => 'chandra.budiman@mail.com',
                'alamat' => 'Jl. Melati No. 12, Bandung',
                'gol_darah' => 'O',
                'riwayat_penyakit' => 'Alergi obat tertentu (penisilin).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Sigit Hirmawan',
                'tanggal_lahir' => '1985-11-22',
                'jenis_kelamin' => 'L',
                'no_telepon' => '0819-9090-1212',
                'email' => 'sigit.hirmawan@mail.com',
                'alamat' => 'Jl. Cempaka No. 8, Surabaya',
                'gol_darah' => 'B',
                'riwayat_penyakit' => 'Diabetes tipe 2 sejak 2020.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
