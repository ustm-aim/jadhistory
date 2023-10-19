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
        $kakitangans = Kakitangan::paginate(10);

        return response()->json($kakitangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaWilayah' => ['required', 'string', 'max:255'],
        ]);

        $wilayah = Kakitangan::create([
            'namaKakitangan' => $request->namaWilayah,
        ]);

        return response()->json(['message' => 'Wilayah Berjaya Ditambah', 'data' => $wilayah], 200);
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
    public function destroy(string $id)
    {
        //
    }
}
