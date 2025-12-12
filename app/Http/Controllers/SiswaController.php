<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    //READ (GET)
    public function read()
    {
        $data = Siswa::with('kelas')->get();
        return response()->json($data);
    }

    //CREATE (POST)
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|unique:siswas',
            'nama' => 'required',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'message' => 'Data berhasil dibuat',
            'data' => $siswa
        ]);
    }

    //UPDATE (PUT)
    public function update(Request $request, $id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'Data not found'], 404);

        $siswa->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $siswa
        ]);
    }

    //DELETE (DELETE)
    public function delete($id)
    {
        $siswa = Siswa::find($id);
        if (!$siswa) return response()->json(['message' => 'Data not found'], 404);

        $siswa->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}