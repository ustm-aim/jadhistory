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
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'namaUnit' => ['required', 'string', 'max:255'],
        ]);

        $unit = Unit::create([
            'bahagianId' => $request->bahagianId,
            'jabatanId' => $request->jabatanId,
            'namaUnit' => $request->namaUnit,
        ]);

        return response()->json(['success' => 'Unit Berjaya Ditambah', 'data' => $unit], 200);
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
    public function destroy(string $unitId)
    {
        $unit = Unit::find($unitId);

        if($unit) {
            return response()->json(['success' => 'Maklumat unit berjaya dipadam', 'data' => Unit::destroy(($unitId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat unit tidak ditemui'], 404);
        }
    }

    public function getUnit()
    {
        $units = Unit::all();

        return response()->json($units);
    }
}
