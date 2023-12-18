<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkopSemakan;

class SkopSemakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skopSemakans = SkopSemakan::paginate(10);

        return response()->json($skopSemakans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaSkopSemakan' => ['required', 'string', 'max:255'],
        ]);

        $skopSemakan = SkopSemakan::create([
            'namaSkopSemakan' => $request->namaSkopSemakan,
        ]);

        return response()->json(['success' => 'Skop Semakan Berjaya Ditambah', 'data' => $skopSemakan], 200);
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
    public function destroy(string $skopSemakanId)
    {
        $skopSemakan = SkopSemakan::find($skopSemakanId);

        if($skopSemakan) {
            return response()->json(['success' => 'Maklumat skop semakan berjaya dipadam', 'data' => SkopSemakan::destroy(($skopSemakanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat skop semakan tidak ditemui'], 404);
        }
    }
}
