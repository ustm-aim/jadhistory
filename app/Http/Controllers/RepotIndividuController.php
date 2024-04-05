<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;

class RepotIndividuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kakitanganId' => ['required'],
            'wilayahId' => ['required'],
            'cawanganId' => ['required'],
            'jawatanKakitangan' => ['required', 'string', 'max:255'],
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'unitId' => ['required'],
            'cawanganId' => ['required'],
            'tarikhAudit' => ['required', 'date'],
            'jenisAuditId' => ['required'],
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'aktivitiSemakanId' => ['required'],
            'kriteriaKetidakpatuhanId' => ['required'],
            'tahapRisikoAudit' => ['required'],
            'catatanAudit' => ['nullable', 'string', 'max:255'],
        ]);

        $audits = Audit::create([
            'kakitanganId' => $request->kakitanganId,
            'wilayahId' => $request->wilayahId,
            'cawanganId' => $request->cawanganId,
            'jawatanKakitangan' => $request->jawatanKakitangan,
            'bahagianId' => $request->bahagianId,
            'jabatanId' => $request->jabatanId,
            'unitId' => $request->unitId,
            'cawanganId' => $request->cawanganId,
            'tarikhAudit' => $request->tarikhAudit,
            'jenisAuditId' => $request->jenisAuditId,
            'skopSemakanId' => $request->skopSemakanId,
            'skopKriteriaId' => $request->skopKriteriaId,
            'aktivitiSemakanId' => $request->aktivitiSemakanId,
            'kriteriaKetidakpatuhanId' => $request->kriteriaKetidakpatuhanId,
            'tahapRisikoAudit' => $request->tahapRisikoAudit,
            'catatanAudit' => $request->catatanAudit,
        ]);

        return response()->json(['success' => 'Ketidakpatuhan Kakitangan Berjaya Ditambah', $audits], 201);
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
