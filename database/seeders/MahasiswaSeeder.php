<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['5025221001', 'Andi Pratama', 'Teknik Informatika'],
            ['5025221002', 'Budi Santoso', 'Teknik Informatika'],
            ['5025221003', 'Citra Lestari', 'Sistem Informasi'],
            ['5025221004', 'Dewi Anggraini', 'Teknik Informatika'],
            ['5025221005', 'Eko Saputra', 'Teknologi Informasi'],
            ['5025221006', 'Fajar Nugroho', 'Teknik Komputer'],
            ['5025221007', 'Gita Permata', 'Sistem Informasi'],
            ['5025221008', 'Hendra Wijaya', 'Teknik Informatika'],
            ['5025221009', 'Indah Puspita', 'Teknologi Informasi'],
            ['5025221010', 'Joko Susilo', 'Teknik Komputer'],
            ['5025221011', 'Kurnia Rahman', 'Teknik Informatika'],
            ['5025221012', 'Lina Marlina', 'Sistem Informasi'],
        ];

        foreach ($data as [$nrp, $nama, $departemen]) {
            Mahasiswa::updateOrCreate(['nrp' => $nrp], compact('nama', 'departemen'));
        }
    }
}
