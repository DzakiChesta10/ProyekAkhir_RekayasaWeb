<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    //READ(GET)
    public function read()
    {
        $data = Guru::all();
        return response()->json($data);
    }

    //CREATE (POST)
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nip' => 'required|unique:gurus',
            'nama' => 'required',
            'mata_pelajaran' => 'required',
        ]);

        $guru = \App\Models\Guru::create($validated);

        return response()->json([
            'message' => 'Data guru berhasil dibuat',
            'data' => $guru
        ]);
    }

    //UPDATE (PUt)
    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);
        if (!$guru) return response()->json(['message' => 'Data not found'], 404);

        $guru->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $guru
        ]);
    }

    //DEELETE (DELETE)
    public function delete($id)
    {
        $guru = Guru::find($id);
        if (!$guru) return response()->json(['message' => 'Data not found'], 404);

        $guru->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}