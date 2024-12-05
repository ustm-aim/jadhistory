<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\Kakitangan;

class LaporanIndividuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Search through storage.
     */

    public function search(Request $request)
    {
        // Get search input request
        $searchKakitanganInput = $request->searchKakitanganInput;

        if ($searchKakitanganInput) {
            // Get kakitangan based on searchKakitanganInput
            $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')->get();

            if ($kakitangans) {
                // Kakitangan information
                $kakitangan = $kakitangans->first();

                // Audit data for kakitangan
                $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()
                    ->with([
                        'kakitangan' => function ($query) {
                            $query->withTrashed();
                        },
                        'wilayah' => function ($query) {
                            $query->withTrashed();
                        },
                        'cawangan' => function ($query) {
                            $query->withTrashed();
                        },
                        'bahagian' => function ($query) {
                            $query->withTrashed();
                        },
                        'jabatan' => function ($query) {
                            $query->withTrashed();
                        },
                        'unit' => function ($query) {
                            $query->withTrashed();
                        },
                        'jenisAudit' => function ($query) {
                            $query->withTrashed();
                        },
                        'skopSemakan' => function ($query) {
                            $query->withTrashed();
                        },
                        'skopKriteria' => function ($query) {
                            $query->withTrashed();
                        },
                        'aktivitiSemakan' => function ($query) {
                            $query->withTrashed();
                        },
                        'kriteriaKetidakpatuhan' => function ($query) {
                            $query->withTrashed();
                        }
                    ])->get();

                return response()->json([
                    'maklumatKakitangan' => [
                        'id' => $kakitangan->id,
                        'idKakitangan' => $kakitangan->idKakitangan,
                        'namaKakitangan' => $kakitangan->namaKakitangan,
                    ],
                    'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
                ], 200);
            } else {
                return response()->json(['error' => 'Tiada Maklumat Kakitangan Ditemui'], 400);
            }
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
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
            'tarikhAudit' => ['required', 'date'],
            'jenisAuditId' => ['required'],
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'aktivitiSemakanId' => ['required'],
            'kriteriaKetidakpatuhanId' => ['required'],
            'tahapRisikoAudit' => ['required'],
            'kesalahanBerulang' => ['required'],
            'catatanAudit' => ['nullable', 'string', 'max:255'],
        ]);

        $existingAudits = Audit::where('kakitanganId', $request->kakitanganId)
            ->where('wilayahId', $request->wilayahId)
            ->where('cawanganId', $request->cawanganId)
            ->where('jawatanKakitangan', $request->jawatanKakitangan)
            ->where('bahagianId', $request->bahagianId)
            ->where('jabatanId', $request->jabatanId)
            ->where('unitId', $request->unitId)
            ->where('tarikhAudit', $request->tarikhAudit)
            ->where('jenisAuditId', $request->jenisAuditId)
            ->where('skopSemakanId', $request->skopSemakanId)
            ->where('skopKriteriaId', $request->skopKriteriaId)
            ->where('aktivitiSemakanId', $request->aktivitiSemakanId)
            ->where('kriteriaKetidakpatuhanId', $request->kriteriaKetidakpatuhanId)
            ->where('tahapRisikoAudit', $request->tahapRisikoAudit)
            ->where('kesalahanBerulang', $request->kesalahanBerulang)
            ->where('catatanAudit', $request->catatanAudit)
            ->exists();

            if ($existingAudits) {
                return response()->json([
                    'error' => 'Tidak dapat merekodkan ketidakpatuhan kakitangan ini. Ketidakpatuhan kakitangan telah wujud.'
                ], 400);
            } else {
                $audits = Audit::create([
                    'kakitanganId' => $request->kakitanganId,
                    'wilayahId' => $request->wilayahId,
                    'cawanganId' => $request->cawanganId,
                    'jawatanKakitangan' => strtoupper($request->jawatanKakitangan),
                    'bahagianId' => $request->bahagianId,
                    'jabatanId' => $request->jabatanId,
                    'unitId' => $request->unitId,
                    'tarikhAudit' => $request->tarikhAudit,
                    'jenisAuditId' => $request->jenisAuditId,
                    'skopSemakanId' => $request->skopSemakanId,
                    'skopKriteriaId' => $request->skopKriteriaId,
                    'aktivitiSemakanId' => $request->aktivitiSemakanId,
                    'kriteriaKetidakpatuhanId' => $request->kriteriaKetidakpatuhanId,
                    'tahapRisikoAudit' => $request->tahapRisikoAudit,
                    'kesalahanBerulang' => $request->kesalahanBerulang,
                ]);
        
                return response()->json([
                    'success' => 'Ketidakpatuhan kakitangan berjaya ditambah', 
                    $audits
                ], 200);
            }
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
                'kakitanganId',
                'wilayahId',
                'cawanganId',
                'jawatanKakitangan',
                'bahagianId',
                'jabatanId',
                'unitId',
                'tarikhAudit',
                'jenisAuditId',
                'skopSemakanId',
                'skopKriteriaId',
                'aktivitiSemakanId',
                'kriteriaKetidakpatuhanId',
                'tahapRisikoAudit',
                'catatanAudit',
                'kesalahanBerulang',
            ]);

            // Current data
            $currentData = [
                'wilayahId' => $audit->wilayahId,
                'cawanganId' => $audit->cawanganId,
                'jawatanKakitangan' => $audit->jawatanKakitangan,
                'bahagianId' => $audit->bahagianId,
                'jabatanId' => $audit->jabatanId,
                'unitId' => $audit->unitId,
                'tarikhAudit' => $audit->tarikhAudit,
                'jenisAuditId' => $audit->jenisAuditId,
                'skopSemakanId' => $audit->skopSemakanId,
                'skopKriteriaId' => $audit->skopKriteriaId,
                'aktivitiSemakanId' => $audit->aktivitiSemakanId,
                'kriteriaKetidakpatuhanId' => $audit->kriteriaKetidakpatuhanId,
                'tahapRisikoAudit' => $audit->tahapRisikoAudit,
                'catatanAudit' => $audit->catatanAudit,
                'kesalahanBerulang' => $audit->kesalahanBerulang,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json([
                    'error' => 'Tiada medan untuk dikemas kini.'
                ], 400);
            }
            else {
                // Validate request
                $request->validate([
                    'wilayahId' => ['required'],
                    'cawanganId' => ['required'],
                    'jawatanKakitangan' => ['required', 'string', 'max:255'],
                    'bahagianId' => ['required'],
                    'jabatanId' => ['required'],
                    'unitId' => ['required'],
                    'tarikhAudit' => ['required', 'date'],
                    'jenisAuditId' => ['required'],
                    'skopSemakanId' => ['required'],
                    'skopKriteriaId' => ['required'],
                    'aktivitiSemakanId' => ['required'],
                    'kriteriaKetidakpatuhanId' => ['required'],
                    'tahapRisikoAudit' => ['required'],
                    'catatanAudit' => ['nullable', 'string', 'max:255'],
                    'kesalahanBerulang' => ['required'],
                ]);

                // Check if the updated data matches any other row
                $existingAudits = Audit::where('kakitanganId', $request->kakitanganId)
                    ->where('wilayahId', $request->wilayahId)
                    ->where('cawanganId', $request->cawanganId)
                    ->where('jawatanKakitangan', $request->jawatanKakitangan)
                    ->where('bahagianId', $request->bahagianId)
                    ->where('jabatanId', $request->jabatanId)
                    ->where('unitId', $request->unitId)
                    ->where('tarikhAudit', $request->tarikhAudit)
                    ->where('jenisAuditId', $request->jenisAuditId)
                    ->where('skopSemakanId', $request->skopSemakanId)
                    ->where('skopKriteriaId', $request->skopKriteriaId)
                    ->where('aktivitiSemakanId', $request->aktivitiSemakanId)
                    ->where('kriteriaKetidakpatuhanId', $request->kriteriaKetidakpatuhanId)
                    ->where('tahapRisikoAudit', $request->tahapRisikoAudit)
                    ->where('kesalahanBerulang', $request->kesalahanBerulang)
                    ->exists();

                if($existingAudits) {
                    return response()->json([
                        'error' => 'Tidak dapat merekodkan ketidakpatuhan kakitangan ini. Ketidakpatuhan kakitangan telah wujud.'
                    ], 400);
                } else {
                    // Apply changes and save
                    $audit->fill([
                        'kakitanganId' => $request->kakitanganId,
                        'wilayahId' => $request->wilayahId,
                        'cawanganId' => $request->cawanganId,
                        'jawatanKakitangan' => strtoupper($request->jawatanKakitangan),
                        'bahagianId' => $request->bahagianId,
                        'jabatanId' => $request->jabatanId,
                        'unitId' => $request->unitId,
                        'tarikhAudit' => $request->tarikhAudit,
                        'jenisAuditId' => $request->jenisAuditId,
                        'skopSemakanId' => $request->skopSemakanId,
                        'skopKriteriaId' => $request->skopKriteriaId,
                        'aktivitiSemakanId' => $request->aktivitiSemakanId,
                        'kriteriaKetidakpatuhanId' => $request->kriteriaKetidakpatuhanId,
                        'tahapRisikoAudit' => $request->tahapRisikoAudit,
                        'kesalahanBerulang' => $request->kesalahanBerulang,
                        'catatanAudit' => $request->catatanAudit ? strtoupper($request->catatanAudit) : null, // Check whether the field is empty first
                    ]);
                    $audit->save();

                    return response()->json([
                        'success' => 'Ketidakpatuhan kakitangan berjaya dikemaskini.', 
                        $audit
                    ], 200);
                }
            }
        } else {
            return response()->json([
                'error' => 'Ketidakpatuhan kakitangan tidak dijumpai.'
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $auditId)
    {
        $audit = Audit::find($auditId);

        if ($audit) {
            return response()->json(['success' => 'Maklumat ketidakpatuhan kakitangan berjaya dipadam', Audit::destroy(($auditId))], 200);
        } else {
            return response()->json(['error' => 'Maklumat ketidakpatuhan kakitangan tidak ditemui'], 404);
        }
    }
}
