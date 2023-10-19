<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cawangan;

class CawanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cawangans = Cawangan::with('wilayah')->paginate(10);

        return response()->json($cawangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pilihWilayahId' => ['required'], // FK - WilayahId
            'namaCawangan' => ['required', 'string', 'max:255'],
        ]);

        $cawangan = Cawangan::create([
            'wilayahId' => $request->pilihWilayahId, // FK - wilayahId
            'namaCawangan' => $request->namaCawangan,
        ]);

        return response()->json(['message' => 'Cawangan Berjaya Ditambah', 'data' => $cawangan], 200);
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
