<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakurikulerController extends Controller
{
    public function index()
    {
        $data = Ekstrakurikuler::all();

        return view('ekskul.index', compact('data'));
    }

    public function create()
    {
        return view('ekskul.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        Ekstrakurikuler::create([
            'nama' => $request->nama
        ]);

        return redirect()
            ->route('ekskul.index')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        return view('ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        $ekskul = Ekstrakurikuler::findOrFail($id);

        $ekskul->update([
            'nama' => $request->nama
        ]);

        return redirect()
            ->route('ekskul.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $ekskul = Ekstrakurikuler::findOrFail($id);

        $ekskul->delete();

        return redirect()
            ->route('ekskul.index')
            ->with('success', 'Data berhasil dihapus');
    }
}