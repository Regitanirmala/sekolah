<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Guru;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::with('guru')->get();
        return view('mata-pelajaran.index', compact('mapel'));
    }

    public function create()
    {
        $guru = Guru::all();
        return view('mata-pelajaran.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'id_guru' => 'required|exists:gurus,id',
        ]);

        MataPelajaran::create($request->all());

        return redirect()->route('mata-pelajaran.index');
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $guru = Guru::all();

        return view('mata-pelajaran.edit', compact('mapel', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_mapel' => 'required',
            'id_guru' => 'required|exists:gurus,id',
        ]);

        $mapel = MataPelajaran::findOrFail($id);
        $mapel->update($request->all());

        return redirect()->route('mata-pelajaran.index');
    }

    public function destroy($id)
    {
        MataPelajaran::findOrFail($id)->delete();

        return redirect()->route('mata-pelajaran.index');
    }
}