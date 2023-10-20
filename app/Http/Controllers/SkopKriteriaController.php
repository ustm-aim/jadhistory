<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkopKriteria;

class SkopKriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $skopKriterias = SkopKriteria::paginate(10);
        
        return response()->json($skopKriterias);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaSkopKriteria' => ['required', 'string', 'max:255'],
        ]);

        $skopKriteria = SkopKriteria::create([
            'namaSkopKriteria' => $request->namaSkopKriteria,
        ]);
    
        return response()->json(['message' => 'Skop Kriteria Berjaya Ditambah', 'data' => $skopKriteria], 200);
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
     * Display skop kriteria data to the front end.
    */
    public function getSkopKriteria()
    {
        $skopKriterias = SkopKriteria::all();

        return response()->json($skopKriterias);
    }
}
