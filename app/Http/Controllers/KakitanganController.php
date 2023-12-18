<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kakitangan;

class KakitanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kakitangans = Kakitangan::with('wilayah', 'cawangan', 'bahagian', 'jabatan', 'unit')->paginate(10);

        return response()->json($kakitangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Perlu buat unique untuk id. Check existing dah ada ke belum
        $request->validate([
            'namaKakitangan' => ['required', 'string', 'max:255'],
            'idKakitangan' => ['required', 'string', 'max:255'],
        ]);

        $kakitangan = Kakitangan::create([
            'namaKakitangan' => $request->namaKakitangan,
            'idKakitangan' => $request->idKakitangan,
        ]);

        return response()->json(['success' => 'Kakitangan Berjaya Ditambah', 'data' => $kakitangan], 200);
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
    public function destroy(string $kakitanganId)
    {
        $kakitangan = Kakitangan::find($kakitanganId);

        if($kakitangan) {
            return response()->json(['success' => 'Maklumat kakitangan berjaya dipadam', 'data' => Kakitangan::destroy(($kakitanganId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat kakitangan tidak ditemui'], 404);
        }
    }
}
