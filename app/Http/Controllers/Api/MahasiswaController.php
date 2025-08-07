<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index() {
        return Mahasiswa::all();
    }

    public function store(Request $request) {
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'nim' => 'required|string|max:50|unique:mahasiswas',
        'email' => 'required|email|unique:mahasiswas',
        'alamat' => 'nullable|string',
        'jurusan' => 'nullable|string',
        'tanggal_lahir' => 'nullable|date',
    ]);
    return Mahasiswa::create($validated);
    }
    // fungsi show, update, destroy...

    public function update(Request $request, $id) {
    $mahasiswa = Mahasiswa::findOrFail($id);
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'nim' => "required|string|max:50|unique:mahasiswas,nim,{$id}",
        'email' => "required|email|unique:mahasiswas,email,{$id}",
        'alamat' => 'nullable|string',
        'jurusan' => 'nullable|string',
        'tanggal_lahir' => 'nullable|date',
    ]);
    $mahasiswa->update($validated);
    return $mahasiswa;
    }

    public function destroy($id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->delete();

    return response()->json(['message' => 'Data berhasil dihapus']);
    }

    public function show($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    return response()->json($mahasiswa);
}



}

