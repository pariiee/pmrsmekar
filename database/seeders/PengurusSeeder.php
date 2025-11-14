<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengurus;

class PengurusSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['jabatan' => 'Ketua', 'nama' => 'DINDA PUTRI AULIA', 'kelas' => 'XI AK 2'],
            ['jabatan' => 'Wakil Ketua', 'nama' => 'RAYIS ABDULLAH MUFID', 'kelas' => 'XI RPL'],

            ['jabatan' => 'Sekretaris 1', 'nama' => 'YASMIN NURKHOIRUNNISA', 'kelas' => 'XI AK 3'],
            ['jabatan' => 'Sekretaris 2', 'nama' => 'NITA MUGNIS AULIA', 'kelas' => 'XI AK 3'],

            ['jabatan' => 'Bendahara 1', 'nama' => 'RATNA KHALISA', 'kelas' => 'XI TKJ 1'],
            ['jabatan' => 'Bendahara 2', 'nama' => 'JIHAN ULFA TALITA ARSYANI', 'kelas' => 'XI AK 2'],
            ['jabatan' => 'Bendahara 3', 'nama' => 'NAELA FAUZIAH R', 'kelas' => 'XI TKJ 1'],

            // dst kamu bisa lanjut tambahkan bagian DIKLAT, IKPD, SIE UKS, TB1, TB2, TB3
        ];

        Pengurus::insert($data);
    }
}
