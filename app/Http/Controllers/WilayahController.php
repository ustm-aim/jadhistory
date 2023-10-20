<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wilayah;

class WilayahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wilayahs = Wilayah::paginate(10);

        return response()->json($wilayahs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaWilayah' => ['required', 'string', 'max:255'],
        ]);

        $wilayah = Wilayah::create([
            'namaWilayah' => $request->namaWilayah,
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

    /**
     * Display wilayah data to the front end.
    */
    public function getWilayah()
    {
        $wilayahs = Wilayah::all();

        return response()->json($wilayahs);
    }
}
