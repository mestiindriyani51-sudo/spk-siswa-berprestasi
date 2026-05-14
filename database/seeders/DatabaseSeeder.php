<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Periode;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        Periode::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 'Ganjil',
            'status' => true,
        ]);

        Kriteria::insert([
            ['kode' => 'C1', 'nama' => 'Nilai Akademik', 'bobot' => 0.40, 'jenis' => 'benefit', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'C2', 'nama' => 'Absensi', 'bobot' => 0.20, 'jenis' => 'benefit', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'C3', 'nama' => 'Sikap', 'bobot' => 0.20, 'jenis' => 'benefit', 'created_at' => now(), 'updated_at' => now()],
            ['kode' => 'C4', 'nama' => 'Ekstrakurikuler', 'bobot' => 0.20, 'jenis' => 'benefit', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}