<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JadwalPerkuliahan;

class JadwalController extends Controller
{
    public function index()
{
    $jadwals = JadwalPerkuliahan::with(['mataKuliah', 'dosen', 'ruangan'])
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

    return response()->json($jadwals);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id'       => 'required|exists:dosens,id',
            'ruangan_id'     => 'required|exists:ruangans,id',
            'hari'           => 'required|string',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $jadwal = JadwalPerkuliahan::create($validated);
        return response()->json($jadwal, 201);
    }

    public function show($id)
    {
        $jadwal = JadwalPerkuliahan::with(['mataKuliah', 'dosen', 'ruangan'])->findOrFail($id);
        return response()->json($jadwal);
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalPerkuliahan::findOrFail($id);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id'       => 'required|exists:dosens,id',
            'ruangan_id'     => 'required|exists:ruangans,id',
            'hari'           => 'required|string',
            'jam_mulai'      => 'required|date_format:H:i',
            'jam_selesai'    => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $jadwal->update($validated);
        return response()->json($jadwal);
    }

    public function destroy($id)
    {
        $jadwal = JadwalPerkuliahan::findOrFail($id);
        $jadwal->delete();

        return response()->json(['message' => 'Jadwal berhasil dihapus']);
    }
}
