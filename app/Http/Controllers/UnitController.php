<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = Unit::with('bahagian', 'jabatan')->paginate(10);
        
        return response()->json($units);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pilihBahagianId' => ['required'], // FK - bahagianId
            'pilihJabatanId' => ['required'], // FK - jabatanId
            'namaUnit' => ['required', 'string', 'max:255'],
        ]);

        $unit = Unit::create([
            'bahagianId' => $request->pilihBahagianId, // FK - bahagianId
            'jabatanId' => $request->pilihBahagianId, // FK - bahagianId
            'namaUnit' => $request->namaUnit,
        ]);

        return response()->json(['message' => 'Jabatan Berjaya Ditambah', 'data' => $unit], 200);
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
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
