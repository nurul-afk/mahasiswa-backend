<?php

namespace App\Http\Controllers\Api;

use App\Models\MataKuliah;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MataKuliahController extends Controller
{
    public function index()
    {
        return MataKuliah::with('dosen')->get();
    }

    public function show($id)
    {
        return MataKuliah::with('dosen')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:mata_kuliahs,kode',
            'nama' => 'required',
            'sks' => 'required|integer|min:1|max:6',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        return MataKuliah::create($validated);
    }

    public function update(Request $request, $id)
    {
        $matkul = MataKuliah::findOrFail($id);
        $validated = $request->validate([
            'kode' => 'required|unique:mata_kuliahs,kode,' . $id,
            'nama' => 'required',
            'sks' => 'required|integer|min:1|max:6',
            'dosen_id' => 'required|exists:dosens,id',
        ]);

        $matkul->update($validated);
        return $matkul;
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();
        return response()->json(['message' => 'Berhasil dihapus']);
    }
}
