<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TetapanPenggunaController extends Controller
{
    /**
     * Display list of access request & user list
     */
    public function index()
    {
        // Access private function
        $permohonanAkses = $this->getAccessRequest();
        $senaraiPengguna = $this->getUserList();

        return response()->json([
            'permohonanAkses' => $permohonanAkses,
            'senaraiPengguna' => $senaraiPengguna,
        ], 200);
    }

    private function getAccessRequest()
    {
        return User::where('statusAuditor', 'tangguh')->paginate(10);
    }

    public function getUserList()
    {
        return User::with('peranan')
            ->whereIn('statusAuditor', ['benar', 'sekat'])
            ->paginate(10);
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
