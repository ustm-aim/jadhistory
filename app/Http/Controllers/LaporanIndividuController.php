<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kakitangan;
use App\Models\Audit;
use App\Models\AuditPeringatan;
use App\Models\Risiko;
use App\Models\RisikoPeringatan;

class LaporanIndividuController extends Controller
{
    /**
     * Display a listing of ketidakpatuhan.
     * Note: $idKakitangan is not the PK of kakitangan tables
     */
    public function indexKetidakpatuhan(string $idKakitangan)
    {
        // Get audit & audit peringatan of kakitangan based on idKakitangan
        $kakitangan = Kakitangan::where('idKakitangan', $idKakitangan)
            ->first();

        // Get audit & audit peringatan related to the kakitangan
        $senaraiKetidakpatuhan = Audit::where('kakitanganId', $kakitangan->id)
            ->select(
                'id', 
                'kakitanganId', 
                'jawatanId',
                'jawatanKakitangan',
                'wilayahId', 
                'cawanganId', 
                'bahagianId', 
                'jabatanId', 
                'unitId', 
                'jenisAuditId', 
                'skopSemakanId', 
                'skopKriteriaId', 
                'aktivitiSemakanId', 
                'kriteriaKetidakpatuhanId',
                'tahapRisikoAudit',
                'kesalahanBerulang',
                'tarikhAudit',
                'catatanAudit',
            )
            ->with([
                'kakitangan' => fn($query) => $query->withTrashed(),
                'jawatan' => fn($query) => $query->withTrashed(),
                'wilayah' => fn($query) => $query->withTrashed(),
                'cawangan' => fn($query) => $query->withTrashed(),
                'bahagian' => fn($query) => $query->withTrashed(),
                'jabatan' => fn($query) => $query->withTrashed(),
                'unit' => fn($query) => $query->withTrashed(),
                'jenisAudit' => fn($query) => $query->withTrashed(),
                'skopSemakan' => fn($query) => $query->withTrashed(),
                'skopKriteria' => fn($query) => $query->withTrashed(),
                'aktivitiSemakan' => fn($query) => $query->withTrashed(),
                'kriteriaKetidakpatuhan' => fn($query) => $query->withTrashed(),
                'auditPeringatans' => fn($query) => $query->select(
                    'id', 
                    'auditId', 
                    'notisPeringatanFile', 
                    'notisPeringatanPath',
                    'tarikhSuratDikeluarkan', 
                    'peringkat'
                ),
            ])
            ->get();

            // Append full URL to each file
            $senaraiKetidakpatuhan->each(function ($audit) {
                $audit->auditPeringatans->each(function ($peringatan) {
                    if ($peringatan->notisPeringatanPath) {
                        $peringatan->fileUrl = asset('storage/' . $peringatan->notisPeringatanPath);
                    }
                });
            });

        return response()->json([
            'senaraiKetidakpatuhan' => $senaraiKetidakpatuhan,
        ], 200);
    }
 
    /**
     * Store a newly created ketidakpatuhan.
     */
    public function storeKetidakpatuhan(Request $request)
    {
        $request->validate([
            'kakitanganId' => ['required'],
            'jawatanId' => ['required'],
            'wilayahId' => ['required'],
            'cawanganId' => ['required'],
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

            // Notis peringatan conditional group
            'notisPeringatan' => ['nullable', 'array'],
            'notisPeringatan.*.notisPeringatanFile' => [
                'required_with:notisPeringatan.*.tarikhSuratDikeluarkan,notisPeringatan.*.peringkat',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240'
            ],
            'notisPeringatan.*.tarikhSuratDikeluarkan' => [
                'required_with:notisPeringatan.*.notisPeringatanFile,notisPeringatan.*.peringkat',
                'date'
            ],
            'notisPeringatan.*.peringkat' => [
                'required_with:notisPeringatan.*.notisPeringatanFile,notisPeringatan.*.tarikhSuratDikeluarkan',
                'string',
                'max:255'
            ],
        ]);

        $existingAudits = Audit::where('kakitanganId', $request->kakitanganId)
            ->where('jawatanId', $request->jawatanId)
            ->where('wilayahId', $request->wilayahId)
            ->where('cawanganId', $request->cawanganId)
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

        if ($existingAudits) {
            return response()->json([
                'error' => 'Tidak dapat merekodkan ketidakpatuhan kakitangan ini. Ketidakpatuhan kakitangan telah wujud.'
            ], 400);
        } else {
            $audits = Audit::create([
                'kakitanganId' => $request->kakitanganId,
                'jawatanId' => $request->jawatanId,
                'wilayahId' => $request->wilayahId,
                'cawanganId' => $request->cawanganId,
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
                'catatanAudit' => strtoupper($request->catatanAudit ?? 'N/A'), // Default to 'N/A' if not provided
            ]);
            
            if ($request->has('notisPeringatan') && is_array($request->notisPeringatan) && count($request->notisPeringatan)) {
                foreach ($request->notisPeringatan as $item) {
                    $file = $item['notisPeringatanFile'];

                    // Stores in storage/app/public/notis-peringatan/ketidakpatuhan
                    $storedPath = $file->store('notis-peringatan/ketidakpatuhan', 'public');

                    AuditPeringatan::create([
                        'auditId' => $audits->id,
                        'notisPeringatanFile' => $file->getClientOriginalName(),
                        'notisPeringatanPath' => $storedPath,
                        'mimeType' => $file->getClientMimeType(),
                        'tarikhSuratDikeluarkan' => $item['tarikhSuratDikeluarkan'],
                        'peringkat' => $item['peringkat'],
                    ]);
                }
            }

            return response()->json([
                'success' => 'Ketidakpatuhan kakitangan berjaya ditambah',
                $audits
            ], 200);
        }
    }

    /**
     * Update the specified ketidakpatuhan resource.
     */
    public function updateKetidakpatuhan(Request $request, string $auditId)
    {
        $audit = Audit::find($auditId);

        if (!$audit) {
            return response()->json([
                'error' => 'Ketidakpatuhan kakitangan tidak dijumpai.'
            ], 404);
        }

        $kakitanganId = $audit->kakitanganId;

        // Check changes in request
        $requestData = $request->only([
            'jawatanId',
            'wilayahId',
            'cawanganId',
            'bahagianId',
            'jabatanId',
            'unitId',
            'jenisAuditId',
            'skopSemakanId',
            'skopKriteriaId',
            'aktivitiSemakanId',
            'kriteriaKetidakpatuhanId',
            'tahapRisikoAudit',
            'kesalahanBerulang',
            'tarikhAudit',
            'catatanAudit',
        ]);

        $currentData = [
            'jawatanId' => $audit->jawatanId,
            'wilayahId' => $audit->wilayahId,
            'cawanganId' => $audit->cawanganId,
            'bahagianId' => $audit->bahagianId,
            'jabatanId' => $audit->jabatanId,
            'unitId' => $audit->unitId,
            'jenisAuditId' => $audit->jenisAuditId,
            'skopSemakanId' => $audit->skopSemakanId,
            'skopKriteriaId' => $audit->skopKriteriaId,
            'aktivitiSemakanId' => $audit->aktivitiSemakanId,
            'kriteriaKetidakpatuhanId' => $audit->kriteriaKetidakpatuhanId,
            'tahapRisikoAudit' => $audit->tahapRisikoAudit,
            'kesalahanBerulang' => $audit->kesalahanBerulang,
            'tarikhAudit' => $audit->tarikhAudit,
            'catatanAudit' => $audit->catatanAudit,
        ];

        if (empty(array_diff_assoc($requestData, $currentData))) {
            return response()->json([
                'error' => 'Tiada medan untuk dikemas kini.'
            ], 400);
        }

        $request->validate([
            'jawatanId' => ['sometimes', 'required'],
            'wilayahId' => ['sometimes', 'required'],
            'cawanganId' => ['sometimes', 'required'],
            'bahagianId' => ['sometimes', 'required'],
            'jabatanId' => ['sometimes', 'required'],
            'unitId' => ['sometimes', 'required'],
            'jenisAuditId' => ['sometimes', 'required'],
            'skopSemakanId' => ['sometimes', 'required'],
            'skopKriteriaId' => ['sometimes', 'required'],
            'aktivitiSemakanId' => ['sometimes', 'required'],
            'kriteriaKetidakpatuhanId' => ['sometimes', 'required'],
            'tahapRisikoAudit' => ['sometimes', 'required'],
            'kesalahanBerulang' => ['sometimes', 'required'],
            'tarikhAudit' => ['sometimes', 'required', 'date'],
            'catatanAudit' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        // Check if the updated data matches any other row
        $existingAudits = Audit::where('kakitanganId', $kakitanganId)
            ->where('jawatanId', $request->jawatanId)
            ->where('wilayahId', $request->wilayahId)
            ->where('cawanganId', $request->cawanganId)
            ->where('bahagianId', $request->bahagianId)
            ->where('jabatanId', $request->jabatanId)
            ->where('unitId', $request->unitId)
            ->where('jenisAuditId', $request->jenisAuditId)
            ->where('skopSemakanId', $request->skopSemakanId)
            ->where('skopKriteriaId', $request->skopKriteriaId)
            ->where('aktivitiSemakanId', $request->aktivitiSemakanId)
            ->where('kriteriaKetidakpatuhanId', $request->kriteriaKetidakpatuhanId)
            ->where('tahapRisikoAudit', $request->tahapRisikoAudit)
            ->where('kesalahanBerulang', $request->kesalahanBerulang)
            ->where('tarikhAudit', $request->tarikhAudit)
            ->where('catatanAudit', $request->catatanAudit)
            ->exists();

        if ($existingAudits) {
            return response()->json([
                'error' => 'Tidak dapat merekodkan ketidakpatuhan kakitangan ini. Ketidakpatuhan kakitangan telah wujud.'
            ], 400);
        }

        // Apply changes and save
        $audit->fill([
            'jawatanId' => $request->jawatanId,
            'wilayahId' => $request->wilayahId,
            'cawanganId' => $request->cawanganId,
            'bahagianId' => $request->bahagianId,
            'jabatanId' => $request->jabatanId,
            'unitId' => $request->unitId,
            'jenisAuditId' => $request->jenisAuditId,
            'skopSemakanId' => $request->skopSemakanId,
            'aktivitiSemakanId' => $request->aktivitiSemakanId,
            'kriteriaKetidakpatuhanId' => $request->kriteriaKetidakpatuhanId,
            'tahapRisikoAudit' => $request->tahapRisikoAudit,
            'kesalahanBerulang' => $request->kesalahanBerulang,
            'tarikhAudit' => $request->tarikhAudit,
            'skopKriteriaId' => $request->skopKriteriaId,
            'catatanAudit' => strtoupper($request->catatanAudit ?? 'N/A'), // Default to 'N/A' if not provided
        ]);

        $audit->save();

        return response()->json([
            'success' => 'Ketidakpatuhan kakitangan berjaya dikemas kini',
            'audit' => $audit 
        ], 200);
    }

    /**
     * Remove the specified ketidakpatuhan resource.
     */
    public function destroyKetidakpatuhan(string $auditId)
    {
        $audit = Audit::find($auditId);

        if ($audit) {
            // Delete audit (parent) & audit peringatan (child)
            $audit->delete();
            
            return response()->json([
                'success' => 'Maklumat ketidakpatuhan kakitangan berjaya dipadam',
            ], 200);
        }

        return response()->json([
            'error' => 'Maklumat ketidakpatuhan kakitangan tidak ditemui'
        ], 404);
    }

    /**
     * Display a listing of risiko tinggi.
     * Note: $idKakitangan is not the PK of kakitangan tables
     */
    public function indexRisikoTinggi(string $idKakitangan)
    {
        // Get risiko & risiko peringatan of kakitangan based on idKakitangan
        $kakitangan = Kakitangan::where('idKakitangan', $idKakitangan)
            ->first();

        // Get audit & audit peringatan related to the kakitangan
        $senaraiRisikoTinggiKakitangan = Risiko::where('kakitanganId', $kakitangan->id)
            ->select(
                'id', 
                'kakitanganId', 
                'jawatanId',
                'wilayahId', 
                'cawanganId', 
                'bahagianId', 
                'jabatanId', 
                'unitId', 
                'jenisAuditId', 
                'skopSemakanId', 
                'tarikhRisiko',
                'penemuanPerkara',
            )
            ->with([
                'kakitangan' => fn($query) => $query->withTrashed(),
                'jawatan' => fn($query) => $query->withTrashed(),
                'wilayah' => fn($query) => $query->withTrashed(),
                'cawangan' => fn($query) => $query->withTrashed(),
                'bahagian' => fn($query) => $query->withTrashed(),
                'jabatan' => fn($query) => $query->withTrashed(),
                'unit' => fn($query) => $query->withTrashed(),
                'jenisAudit' => fn($query) => $query->withTrashed(),
                'skopSemakan' => fn($query) => $query->withTrashed(),
                'risikoPeringatans' => fn($query) => $query->select(
                    'id', 
                    'risikoId', 
                    'notisPeringatanFile', 
                    'notisPeringatanPath',
                    'tarikhSuratDikeluarkan', 
                    'peringkat'
                ),
            ])
            ->get();

        // Append full URL to each file
        $senaraiRisikoTinggiKakitangan->each(function ($risiko) {
            $risiko->risikoPeringatans->each(function ($peringatan) {
                if ($peringatan->notisPeringatanPath) {
                    $peringatan->fileUrl = asset('storage/' . $peringatan->notisPeringatanPath);
                }
            });
        });

        return response()->json([
            'senaraiRisikoTinggi' => $senaraiRisikoTinggiKakitangan,
        ], 200);
    }

    /**
     * Store a newly created risiko tinggi.
     */
    public function storeRisikoTinggi(Request $request)
    {
        $request->validate([
            'kakitanganId' => ['required'],
            'jawatanId' => ['required'],
            'wilayahId' => ['required'],
            'cawanganId' => ['required'],
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'unitId' => ['required'],
            'tarikhRisiko' => ['required', 'date'],
            'jenisAuditId' => ['required'],
            'skopSemakanId' => ['required'],
            'penemuanPerkara' => ['nullable', 'string', 'max:255'],
        ]);

        $existingRisikos = Risiko::where('kakitanganId', $request->kakitanganId)
            ->where('jawatanId', $request->jawatanId)
            ->where('wilayahId', $request->wilayahId)
            ->where('cawanganId', $request->cawanganId)
            ->where('bahagianId', $request->bahagianId)
            ->where('jabatanId', $request->jabatanId)
            ->where('unitId', $request->unitId)
            ->where('jenisAuditId', $request->jenisAuditId)
            ->where('skopSemakanId', $request->skopSemakanId)
            ->where('tarikhRisiko', $request->tarikhAudit)
            ->exists();

        if ($existingRisikos) {
            return response()->json([
                'error' => 'Tidak dapat merekodkan risiko kakitangan ini. Risiko kakitangan telah wujud.'
            ], 400);
        } else {
            $risiko = Risiko::create([
                'kakitanganId' => $request->kakitanganId,
                'jawatanId' => $request->jawatanId,
                'wilayahId' => $request->wilayahId,
                'cawanganId' => $request->cawanganId,
                'bahagianId' => $request->bahagianId,
                'jabatanId' => $request->jabatanId,
                'unitId' => $request->unitId,
                'tarikhRisiko' => $request->tarikhRisiko,
                'jenisAuditId' => $request->jenisAuditId,
                'skopSemakanId' => $request->skopSemakanId,
                'skopKriteriaId' => $request->skopKriteriaId,
                'penemuanPerkara' => strtoupper($request->penemuanPerkara ?? 'N/A'), // Default to 'N/A' if not provided
            ]);
            
            if ($request->has('notisPeringatan') && is_array($request->notisPeringatan) && count($request->notisPeringatan)) {
                foreach ($request->notisPeringatan as $item) {
                    $file = $item['notisPeringatanFile'];

                    // Check file type and file limit


                    // Stores in storage/app/public/notis-peringatan/risiko-tinggi
                    $storedPath = $file->store('notis-peringatan/risiko-tinggi', 'public');

                    RisikoPeringatan::create([
                        'risikoId' => $risiko->id,
                        'notisPeringatanFile' => $file->getClientOriginalName(),
                        'notisPeringatanPath' => $storedPath,
                        'mimeType' => $file->getClientMimeType(),
                        'tarikhSuratDikeluarkan' => $item['tarikhSuratDikeluarkan'],
                        'peringkat' => $item['peringkat'],
                    ]);
                }
            }

            return response()->json([
                'success' => 'Risiko tinggi berjaya ditambah',
                $risiko
            ], 200);
        }
    }

    /**
     * Update the specified risiko tinggi resource.
     */
    public function updateRisikoTinggi(Request $request, string $risikoId)
    {
        $risiko = Risiko::find($risikoId);

        if (!$risiko) {
            return response()->json([
                'error' => 'Risiko tinggi kakitangan tidak dijumpai.'
            ], 404);
        }

        $kakitanganId = $risiko->kakitanganId;

        // Check changes in request
        $requestData = $request->only([
            'jawatanId',
            'wilayahId',
            'cawanganId',
            'bahagianId',
            'jabatanId',
            'unitId',
            'tarikhRisiko',
            'jenisAuditId',
            'skopSemakanId',
            'penemuanPerkara',
        ]);

        $currentData = [
            'jawatanId' => $risiko->jawatanId,
            'wilayahId' => $risiko->wilayahId,
            'cawanganId' => $risiko->cawanganId,
            'bahagianId' => $risiko->bahagianId,
            'jabatanId' => $risiko->jabatanId,
            'unitId' => $risiko->unitId,
            'tarikhRisiko' => $risiko->tarikhRisiko,
            'jenisAuditId' => $risiko->jenisAuditId,
            'skopSemakanId' => $risiko->skopSemakanId,
            'penemuanPerkara' => $risiko->penemuanPerkara,
        ];

        if (empty(array_diff_assoc($requestData, $currentData))) {
            return response()->json([
                'error' => 'Tiada medan untuk dikemas kini.'
            ], 400);
        }

        $request->validate([
            'jawatanId' => ['sometimes', 'required'],
            'wilayahId' => ['sometimes', 'required'],
            'cawanganId' => ['sometimes', 'required'],
            'bahagianId' => ['sometimes', 'required'],
            'jabatanId' => ['sometimes', 'required'],
            'unitId' => ['sometimes', 'required'],
            'tarikhRisiko' => ['sometimes', 'required', 'date'],
            'jenisAuditId' => ['sometimes', 'required'],
            'skopSemakanId' => ['sometimes', 'required'],
            'penemuanPerkara' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        // Check if the updated data matches any other row
        $existingRisikos = Risiko::where('kakitanganId', $kakitanganId)
            ->where('jawatanId', $request->jawatanId)
            ->where('wilayahId', $request->wilayahId)
            ->where('cawanganId', $request->cawanganId)
            ->where('bahagianId', $request->bahagianId)
            ->where('jabatanId', $request->jabatanId)
            ->where('unitId', $request->unitId)
            ->where('tarikhRisiko', $request->tarikhRisiko)
            ->where('jenisAuditId', $request->jenisAuditId)
            ->where('skopSemakanId', $request->skopSemakanId)
            ->where('penemuanPerkara', $request->penemuanPerkara)
            ->exists();

        if ($existingRisikos) {
            return response()->json([
                'error' => 'Tidak dapat merekodkan risiko tinggi kakitangan ini. Risiko tinggi kakitangan telah wujud.'
            ], 400);
        }

        // Apply changes and save
        $risiko->fill([
            'jawatanId' => $request->jawatanId,
            'wilayahId' => $request->wilayahId,
            'cawanganId' => $request->cawanganId,
            'bahagianId' => $request->bahagianId,
            'jabatanId' => $request->jabatanId,
            'unitId' => $request->unitId,
            'tarikhRisiko' => $request->tarikhRisiko,
            'jenisAuditId' => $request->jenisAuditId,
            'skopSemakanId' => $request->skopSemakanId,
            'penemuanPerkara' => strtoupper($request->penemuanPerkara),
        ]);

        $risiko->save();

        return response()->json([
            'success' => 'Risiko tinggi kakitangan berjaya dikemas kini',
            'risiko' => $risiko
        ], 200);
    }

    /**
     * Remove the specified risiko tinggi resource.
     */
    public function destroyRisikoTinggi(string $risikoId)
    {
        $risiko = Risiko::find($risikoId);

        if ($risiko) {
            // Delete risiko (parent) & risiko peringatan (child)
            $risiko->delete();

            return response()->json([
                'success' => 'Maklumat risiko tinggi kakitangan berjaya dipadam', 
            ], 200);
        } else {
            return response()->json([
                'error' => 'Maklumat risiko tinggi kakitangan tidak ditemui'
            ], 404);
        }
    }
}
