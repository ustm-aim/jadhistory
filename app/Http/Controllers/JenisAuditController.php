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

        return response()->json(['success' => 'Jenis Audit Berjaya Ditambah', 'data' => $jenisAudit], 200);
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
    public function destroy(string $jenisAuditId)
    {
        $jenisAudit = JenisAudit::find($jenisAuditId);

        if($jenisAudit) {
            return response()->json(['success' => 'Maklumat jenis audit berjaya dipadam', 'data' => JenisAudit::destroy(($jenisAuditId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat jenis audit tidak ditemui'], 404);
        }
    }
}
