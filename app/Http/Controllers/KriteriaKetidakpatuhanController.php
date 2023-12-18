<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaKetidakpatuhan;

class KriteriaKetidakpatuhanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteriaKetidakpatuhans = KriteriaKetidakpatuhan::with('skopKriteria')->paginate(10);

        return response()->json($kriteriaKetidakpatuhans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'skopKriteriaId' => ['required'],
            'kodKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
            'namaKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
        ]);

        $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
            'skopKriteriaId' => $request->skopKriteriaId,
            'kodKriteriaKetidakpatuhan' => $request->kodKriteriaKetidakpatuhan,
            'namaKriteriaKetidakpatuhan' => $request->namaKriteriaKetidakpatuhan,
        ]);

        return response()->json(['success' => 'Kriteria Ketidakpatuhan Berjaya Ditambah', 'data' => $kriteriaKetidakpatuhan], 200);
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
    public function destroy(string $kriteriaKetidakpatuhanId)
    {
        $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::find($kriteriaKetidakpatuhanId);

        if($kriteriaKetidakpatuhan) {
            return response()->json(['success' => 'Maklumat kriteria ketidakpatuhan berjaya dipadam', 'data' => KriteriaKetidakpatuhan::destroy(($kriteriaKetidakpatuhanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat kriteria ketidakpatuhan tidak ditemui'], 404);
        }
    }
}
