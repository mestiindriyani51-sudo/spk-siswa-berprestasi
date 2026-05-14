<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Nilai;
use App\Models\Kriteria;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalNilai = Nilai::count();
        $totalKriteria = Kriteria::count();

        $kelas = Siswa::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->count('kelas');

        $ranking = Siswa::with('nilai')
            ->has('nilai')
            ->get()
            ->map(function ($siswa) {
                $nilai = $siswa->nilai;

                $skor = (
                    ($nilai->akademik ?? 0) +
                    ($nilai->absensi ?? 0) +
                    ($nilai->sikap ?? 0) +
                    ($nilai->ekstrakurikuler ?? 0)
                ) / 4;

                return [
                    'nama' => $siswa->nama,
                    'skor' => round($skor, 2),
                ];
            })
            ->sortByDesc('skor')
            ->take(10)
            ->values();

        $namaRanking = $ranking->pluck('nama')->toArray();
        $skorRanking = $ranking->pluck('skor')->toArray();

        return view('dashboard', compact(
            'totalSiswa',
            'totalNilai',
            'totalKriteria',
            'kelas',
            'namaRanking',
            'skorRanking'
        ));
    }
}