<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    //READ (GET)
    public function read()
    {
        $data = Kelas::all();
        return response()->json($data);
    }

    //CREATE (POST)
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required',
        ]);

        $kelas = Kelas::create($validated);

        return response()->json([
            'message' => 'Data kelas berhasil dibuat',
            'data' => $kelas
        ]);
    }

    //UPDATE (PUT/)
    public function update(Request $request, $id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) return response()->json(['message' => 'Data not found'], 404);

        $kelas->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $kelas
        ]);
    }

    //DELETE (DELETE)
    public function delete($id)
    {
        $kelas = Kelas::find($id);
        if (!$kelas) return response()->json(['message' => 'Data not found'], 404);

        $kelas->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}