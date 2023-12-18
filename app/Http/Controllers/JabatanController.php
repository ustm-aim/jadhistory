<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jabatans = Jabatan::with('bahagian')->paginate(10);

        return response()->json($jabatans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bahagianId' => ['required'],
            'namaJabatan' => ['required', 'string', 'max:255'],
        ]);

        $jabatan = Jabatan::create([
            'bahagianId' => $request->bahagianId,
            'namaJabatan' => $request->namaJabatan,
        ]);

        return response()->json(['success' => 'Jabatan Berjaya Ditambah', 'data' => $jabatan], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $jabatanId)
    {
        $jabatan = Jabatan::find($jabatanId);

        if($jabatan) {
            return response()->json(['success' => 'Maklumat jabatan berjaya dipadam', 'data' => Jabatan::destroy(($jabatanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat jabatan tidak ditemui'], 404);
        }
    }

    /**
     * Display bahagian data to the front end.
    */
    public function getJabatan()
    {
        $jabatans = Jabatan::all();

        return response()->json($jabatans);
    }
}
