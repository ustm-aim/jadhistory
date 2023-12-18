<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahagian;

class BahagianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bahagians = Bahagian::paginate(10);

        return response()->json($bahagians);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaBahagian' => ['required', 'string', 'max:255'],
        ]);

        $bahagian = Bahagian::create([
            'namaBahagian' => $request->namaBahagian,
        ]);

        return response()->json(['success' => 'Bahagian Berjaya Ditambah', 'data' => $bahagian], 200);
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
    public function destroy(string $bahagianId)
    {
        $bahagian = Bahagian::find($bahagianId);

        if($bahagian) {
            return response()->json(['success' => 'Maklumat bahagian berjaya dipadam', 'data' => Bahagian::destroy(($bahagianId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat bahagian tidak ditemui'], 404);
        }
    }

    /**
     * Display bahagian data to the front end.
    */
    public function getBahagian()
    {
        $bahagians = Bahagian::all();

        return response()->json($bahagians);
    }
}
