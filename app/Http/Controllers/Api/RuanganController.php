<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
{
    // Hanya mengembalikan data ruangan dengan format JSON
    return response()->json(Ruangan::select('id', 'nama')->get());
}

public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:100',
        'lokasi' => 'required|string|max:100',
        'kapasitas' => 'required|integer|min:1',
        'status' => 'required|in:tersedia,tidak',
    ]);

    \App\Models\Ruangan::create($request->all());
    return redirect()->route('ruangan.index')->with('success', '✅ Data berhasil ditambahkan.');
}

public function show($id)
{
    $ruangan = \App\Models\Ruangan::findOrFail($id);
    return view('ruangan.show', compact('ruangan'));
}

public function edit($id)
{
    $ruangan = \App\Models\Ruangan::findOrFail($id);
    return view('ruangan.edit', compact('ruangan'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string|max:100',
        'lokasi' => 'required|string|max:100',
        'kapasitas' => 'required|integer|min:1',
        'status' => 'required|in:tersedia,tidak',
    ]);

    $ruangan = \App\Models\Ruangan::findOrFail($id);
    $ruangan->update($request->all());

    return redirect()->route('ruangan.index')->with('success', '✏️ Data berhasil diperbarui.');
}

public function destroy($id)
{
    \App\Models\Ruangan::findOrFail($id)->delete();
    return redirect()->route('ruangan.index')->with('success', '🗑️ Data berhasil dihapus.');
}
}