<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SPKController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->kelas;

        $daftarKelas = Siswa::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        $query = Siswa::with('nilai')->has('nilai');

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $hasil = $query->get()->map(function ($siswa) {
            $nilai = $siswa->nilai;

            $skor = (
                ($nilai->akademik ?? 0) +
                ($nilai->absensi ?? 0) +
                ($nilai->sikap ?? 0) +
                ($nilai->ekstrakurikuler ?? 0)
            ) / 4;

            return [
                'siswa' => $siswa,
                'skor' => round($skor / 100, 4),
            ];
        })->sortByDesc('skor')->values();

        return view('spk.index', compact('hasil', 'kelas', 'daftarKelas'));
    }

    public function pdf(Request $request)
    {
        $kelas = $request->kelas;
        $mode = $request->mode;

        $query = Siswa::with('nilai')->has('nilai');

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $hasil = $query->get()->map(function ($siswa) {
            $nilai = $siswa->nilai;

            $skor = (
                ($nilai->akademik ?? 0) +
                ($nilai->absensi ?? 0) +
                ($nilai->sikap ?? 0) +
                ($nilai->ekstrakurikuler ?? 0)
            ) / 4;

            return [
                'siswa' => $siswa,
                'skor' => round($skor / 100, 4),
            ];
        })->sortByDesc('skor')->values();

        if ($mode === 'download') {
            $pdf = Pdf::loadView('spk.pdf', [
                'hasil' => $hasil,
                'kelas' => $kelas,
                'download' => true,
            ])->setPaper('A4', 'portrait');

            return $pdf->download('laporan-ranking-kelas-' . ($kelas ?: 'semua') . '.pdf');
        }

        return view('spk.pdf', [
            'hasil' => $hasil,
            'kelas' => $kelas,
            'download' => false,
        ]);
    }
}