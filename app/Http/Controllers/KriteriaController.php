<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        return view('kriteria.index', compact('kriterias'));
    }

    public function edit(Kriteria $kriterium)
    {
        return view('kriteria.edit', ['kriteria' => $kriterium]);
    }

    public function update(Request $request, Kriteria $kriterium)
    {
        $request->validate([
            'nama' => 'required',
            'bobot' => 'required|numeric|min:0|max:1',
            'jenis' => 'required|in:benefit,cost',
        ]);

        $kriterium->update($request->only('nama', 'bobot', 'jenis'));

        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diperbarui.');
    }
}