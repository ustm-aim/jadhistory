<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\Kakitangan;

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
     * Search through storage.
     */

    public function search(Request $request)
    {
        // Get search input request
        $searchKakitanganInput = $request->searchKakitanganInput;

        if ($searchKakitanganInput) {
            // Get kakitangan based on searchKakitanganInput
            $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
                ->orWhere('namaKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
                ->get();

            if ($kakitangans->count() > 1) {
                // Initialize an array to store kakitangan information
                $maklumatKakitangan = [];

                // Iterate over each Kakitangan and get information
                foreach ($kakitangans as $kakitangan) {
                    $maklumatKakitangan[] = [
                        'id' => $kakitangan->id,
                        'idKakitangan' => $kakitangan->idKakitangan,
                        'namaKakitangan' => $kakitangan->namaKakitangan,
                    ];
                }
                return response()->json($maklumatKakitangan);
            } elseif ($kakitangans->count() === 1) {
                // Kakitangan information
                $kakitangan = $kakitangans->first();

                // Audit data for kakitangan
                $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()
                    ->with([
                        'kakitangan:id,namaKakitangan',
                        'wilayah:id,namaWilayah',
                        'cawangan:id,namaCawangan',
                        'bahagian:id,namaBahagian',
                        'jabatan:id,namaJabatan',
                        'unit:id,namaUnit',
                        'jenisAudit:id,namaJenisAudit',
                        'skopSemakan:id,namaSkopSemakan',
                        'skopKriteria:id,namaSkopKriteria',
                        'aktivitiSemakan:id,namaAktivitiSemakan',
                        'kriteriaKetidakpatuhan:id,namaKriteriaKetidakpatuhan'
                    ])->paginate(10);

                return response()->json([
                    'maklumatKakitangan' => [
                        'id' => $kakitangan->id,
                        'idKakitangan' => $kakitangan->idKakitangan,
                        'namaKakitangan' => $kakitangan->namaKakitangan,
                    ],
                    'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
                ]);
            } else {
                return response()->json(['error' => 'Tiada maklumat kakitangan ditemui'], 400);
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

        $audits = Audit::create([
            'kakitanganId' => $request->kakitanganId,
            'wilayahId' => $request->wilayahId,
            'cawanganId' => $request->cawanganId,
            'jawatanKakitangan' => $request->jawatanKakitangan,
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
            return response()->json(['success' => 'Maklumat Ketidakpatuhan Kakitangan Berjaya Dipadam', Audit::destroy(($auditId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat Ketidakpatuhan Kakitangan Tidak Ditemui'], 404);
        }
    }
}
