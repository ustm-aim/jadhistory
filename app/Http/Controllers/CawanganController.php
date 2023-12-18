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
            'wilayahId' => ['required'],
            'namaCawangan' => ['required', 'string', 'max:255'],
        ]);

        $cawangan = Cawangan::create([
            'wilayahId' => $request->wilayahId,
            'namaCawangan' => $request->namaCawangan,
        ]);

        return response()->json(['success' => 'Cawangan Berjaya Ditambah', 'data' => $cawangan], 200);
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
    public function destroy(string $cawanganId)
    {
        $cawangan = Cawangan::find($cawanganId);

        if($cawangan) {
            return response()->json(['success' => 'Maklumat cawangan berjaya dipadam', 'data' => Cawangan::destroy(($cawanganId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat cawangan tidak ditemui'], 404);
        }
    }

    public function getCawangan() {
        $cawangans = Cawangan::all();

        return response()->json($cawangans);
    }
}
