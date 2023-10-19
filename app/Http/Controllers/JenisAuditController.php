<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisAudit;

class JenisAuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jenisAudits = JenisAudit::paginate(10);

        return response()->json($jenisAudits);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaJenisAudit' => ['required', 'string', 'max:255'],
        ]);

        $jenisAudit = JenisAudit::create([
            'namaJenisAudit' => $request->namaJenisAudit,
        ]);

        return response()->json(['message' => 'Jenis Audit Berjaya Ditambah', 'data' => $jenisAudit], 200);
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
}
