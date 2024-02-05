<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TetapanPenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Access private function
        $permohonanAkses = $this->getPermohonanAkses();
        $senaraiPengguna = $this->getSenaraiPengguna();

        return response()->json([
            'permohonanAksesData' => $permohonanAkses,
            'senaraiPenggunaData' => $senaraiPengguna,
        ]);
    }

    private function getPermohonanAkses() {
        $users = User::where('status', 'tangguh')->get();
    }

    public function getSenaraiPengguna() {
        $alluser = User::all();

        return response()->json(['data'=>$alluser], 200);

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
