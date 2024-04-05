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
    public function update(Request $request, string $auditId)
    {
        $audit = Audit::find($auditId);

        if ($audit) {
            // Check changes in request
            $requestData = $request->only([
                'wilayahId', 
                'cawanganId',
                'jawatanKakitangan',
                'bahagianId',
                'jabatanId',
                'unitId',
                'cawanganId',
                'tarikhAudit',
                'jenisAuditId',
                'skopSemakanId',
                'skopKriteriaId',
                'aktivitiSemakanId',
                'kriteriaKetidakpatuhanId',
                'tahapRisikoAudit',
                'catatanAudit'
            ]);

            $currentData = [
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
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                $request->validate([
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

                $audit->fill($request->only([
                    'wilayahId', 
                    'cawanganId',
                    'jawatanKakitangan',
                    'bahagianId',
                    'jabatanId',
                    'unitId',
                    'cawanganId',
                    'tarikhAudit',
                    'jenisAuditId',
                    'skopSemakanId',
                    'skopKriteriaId',
                    'aktivitiSemakanId',
                    'kriteriaKetidakpatuhanId',
                    'tahapRisikoAudit',
                    'catatanAudit'
                ]));

                $audit->save();

                return response()->json(['success' => 'Ketidakpatuhan Kakitangan Berjaya Dikemas Kini.', $audit], 200);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $auditId)
    {
        $audit = Audit::find($auditId);

        if($audit) {
            return response()->json(['success' => 'Maklumat Ketidakpatuhan Kakitangan Berjaya Dipadam', Audit::destroy(($audit))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat Ketidakpatuhan Kakitangan Tidak Ditemui'], 404);
        }
    }
}
