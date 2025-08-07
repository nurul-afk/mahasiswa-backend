<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;


class DosenController extends Controller
{
    public function index()
    {
        return Dosen::all();
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'nip' => 'required|string|max:50|unique:dosens',
        'email' => 'required|email|unique:dosens',
        'alamat' => 'required|string|max:255',
        'prodi' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
    ]);

    return Dosen::create($validated);
}

    public function show($id)
{
    $dosen = Dosen::findOrFail($id);
    return response()->json($dosen);
}

    public function update(Request $request, $id)
    {
        $dosen = Dosen::findOrFail($id);

        $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'nip' => 'required|string|max:50|unique:dosens,nip,' . $id,
        'email' => 'required|email|unique:dosens,email,' . $id,
        'alamat' => 'required|string|max:255',
        'prodi' => 'required|string|max:100',
        'tanggal_lahir' => 'required|date',
        ]);

        $dosen->update($validated);
        return $dosen;
    }

    public function destroy($id)
    {
        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return response()->json(['message' => 'Dosen berhasil dihapus']);
    }


}

