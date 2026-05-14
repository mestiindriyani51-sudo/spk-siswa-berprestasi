<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Nilai;
use App\Models\Periode;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['siswa', 'periode', 'ekstrakurikulerData'])
            ->latest()
            ->paginate(10);

        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $periodes = Periode::orderBy('tahun_ajaran', 'desc')->get();
        $ekskuls = Ekstrakurikuler::orderBy('nama')->get();

        return view('nilai.create', compact('siswas', 'periodes', 'ekskuls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'periode_id' => 'required|exists:periodes,id',
            'akademik' => 'required|numeric|min:0|max:100',
            'absensi' => 'required|numeric|min:0|max:100',
            'sikap' => 'required|numeric|min:0|max:100',

            // EKSKUL OPSIONAL
            'ekstrakurikuler_id' => 'nullable|exists:ekstrakurikulers,id',
            'ekstrakurikuler' => 'nullable|numeric|min:0|max:100',
        ]);

        $cek = Nilai::where('siswa_id', $request->siswa_id)
            ->where('periode_id', $request->periode_id)
            ->exists();

        if ($cek) {
            return back()
                ->withInput()
                ->withErrors([
                    'siswa_id' => 'Nilai siswa pada periode ini sudah ada.'
                ]);
        }

        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'periode_id' => $request->periode_id,
            'akademik' => $request->akademik,
            'absensi' => $request->absensi,
            'sikap' => $request->sikap,

            // kalau tidak ikut ekskul, simpan null dan nilai 0
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id ?: null,
            'ekstrakurikuler' => $request->ekstrakurikuler ?? 0,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil ditambahkan.');
    }

    public function edit(Nilai $nilai)
    {
        $periodes = Periode::orderBy('tahun_ajaran', 'desc')->get();
        $ekskuls = Ekstrakurikuler::orderBy('nama')->get();

        return view('nilai.edit', compact('nilai', 'periodes', 'ekskuls'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'periode_id' => 'required|exists:periodes,id',
            'akademik' => 'required|numeric|min:0|max:100',
            'absensi' => 'required|numeric|min:0|max:100',
            'sikap' => 'required|numeric|min:0|max:100',

            // EKSKUL OPSIONAL
            'ekstrakurikuler_id' => 'nullable|exists:ekstrakurikulers,id',
            'ekstrakurikuler' => 'nullable|numeric|min:0|max:100',
        ]);

        $nilai->update([
            'periode_id' => $request->periode_id,
            'akademik' => $request->akademik,
            'absensi' => $request->absensi,
            'sikap' => $request->sikap,

            // kalau tidak ikut ekskul, simpan null dan nilai 0
            'ekstrakurikuler_id' => $request->ekstrakurikuler_id ?: null,
            'ekstrakurikuler' => $request->ekstrakurikuler ?? 0,
        ]);

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();

        return redirect()
            ->route('nilai.index')
            ->with('success', 'Data nilai berhasil dihapus.');
    }
}