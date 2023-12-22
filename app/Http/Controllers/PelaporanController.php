<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kakitangan;

class PelaporanController extends Controller
{
    public function search(Request $request) {
        $searchKakitangan = $request->searchKakitangan;

        $querySearchKakitangan = Kakitangan::with('wilayah', 'cawangan', 'bahagian', 'jabatan', 'unit')
            ->where('idKakitangan', 'like', '%'.$searchKakitangan.'%')
            ->orWhere('namaKakitangan', 'like', '%'.$searchKakitangan.'%')
            ->get();

        if($querySearchKakitangan) {
            return response()->json($querySearchKakitangan);
        }
        else {
            return response()->json(['error' => 'Tiada maklumat kakitangan ditemui'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
