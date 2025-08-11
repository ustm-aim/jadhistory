<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kakitangan;
use App\Models\Audit;
use App\Models\AuditPeringatan;

class LaporanIndividuController extends Controller
{
    /**
     * Display a listing of kesalahan berulang.
     */
    public function indexKesalahanBerulang(string $idKakitangan)
    {
        // Get table kakitangans data based on the $idKakitangan
        $kakitangan = Kakitangan::where('idKakitangan', $idKakitangan)
            ->first();

        // Get audits related to the kakitangan
        $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()
            ->with([
                'kakitangan' => fn($query) => $query->withTrashed(),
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
            ])
            ->get();

        return response()->json([
            'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
        ], 200);
    }

    /**
     * Store a newly created kesalahan berulang.
     */
    public function storeKesalahanBerulang(Request $request)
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
                'max:2048'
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

                    // Stores in storage/app/public/notis-peringatan/kesalahan-berulang
                    $storedPath = $file->store('notis-peringatan/kesalahan-berulang', 'public');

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
                'success' => 'Ketidakpatuhan kakitangan (Kesalahan Berulang) berjaya ditambah',
                $audits
            ], 200);
        }
    }

    /**
     * Update the specified kesalahan berulang resource.
     */
    public function updateKesalahanBerulang(Request $request, string $auditId)
    {
        $audit = Audit::find($auditId);

        if (!$audit) {
            return response()->json([
                'error' => 'Ketidakpatuhan kakitangan tidak dijumpai.'
            ], 404);
        }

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
            'kesalahanBerulang',
            'catatanAudit',
        ]);

        $currentData = $audit->only(array_keys($requestData));
        //     'wilayahId' => $audit->wilayahId,
        //     'cawanganId' => $audit->cawanganId,
        //     'jawatanKakitangan' => $audit->jawatanKakitangan,
        //     'bahagianId' => $audit->bahagianId,
        //     'jabatanId' => $audit->jabatanId,
        //     'unitId' => $audit->unitId,
        //     'tarikhAudit' => $audit->tarikhAudit,
        //     'jenisAuditId' => $audit->jenisAuditId,
        //     'skopSemakanId' => $audit->skopSemakanId,
        //     'skopKriteriaId' => $audit->skopKriteriaId,
        //     'aktivitiSemakanId' => $audit->aktivitiSemakanId,
        //     'kriteriaKetidakpatuhanId' => $audit->kriteriaKetidakpatuhanId,
        //     'tahapRisikoAudit' => $audit->tahapRisikoAudit,
        //     'kesalahanBerulang' => $audit->kesalahanBerulang,
        //     'catatanAudit' => $audit->catatanAudit,
        // ];


        if (empty(array_diff_assoc($requestData, $currentData))) {
            return response()->json([
                'error' => 'Tiada medan untuk dikemas kini.'
            ], 400);
        }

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
            'kesalahanBerulang' => ['required'],
            'catatanAudit' => ['nullable', 'string', 'max:255'],
        ]);


        // Check for duplication
        $duplicateCheck = Audit::where(function ($query) use ($requestData) {
            foreach ($requestData as $field => $value) {
                if (!is_null($value)) {
                    $query->where($field, $value);
                }
            }
        })
            ->where('id', '!=', $auditId) // Exclude the current record
            ->exists();

        if ($duplicateCheck) {
            return response()->json([
                'error' => 'Tidak dapat merekodkan ketidakpatuhan kakitangan ini. Ketidakpatuhan kakitangan telah wujud.'
            ], 400);
        }

        // Apply changes and save
        $audit->fill($requestData);
        $audit->catatanAudit = strtoupper($audit->catatanAudit ?? 'N/A');
        $audit->save();

        return response()->json([
            'success' => 'Ketidakpatuhan kakitangan berjaya dikemaskini.',
            $audit,
        ], 200);
    }


    /**
     * Remove the specified kesalahan berulang resource.
     */
    public function destroyKesalahanBerulang(string $auditId)
    {
        $audit = Audit::find($auditId);

        if ($audit) {
            return response()->json(['success' => 'Maklumat ketidakpatuhan kakitangan berjaya dipadam', Audit::destroy(($auditId))], 200);
        } else {
            return response()->json(['error' => 'Maklumat ketidakpatuhan kakitangan tidak ditemui'], 404);
        }
    }

    /**
     * Search through storage.
     */

    // public function search(Request $request)
    // {
        // Get search input request
        // $searchInput = $request -> input('searchInput');

        // if ($searchInput) {
        //     $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchInput . '%')
        //         ->orWhere('namaKakitangan', 'LIKE', '%' . $searchInput . '%')
        //         ->paginate(10);

        //         return response()->json($kakitangans, 200);
        // } else {
        //     return response()->json(['error' => 'Search input is required'], 400);
        // }

        // $searchKakitanganInput = $request->searchKakitanganInput;

        // if ($searchKakitanganInput) {
        //     // Get kakitangan based on searchKakitanganInput
        //     $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')->get();

        //     if ($kakitangans) {
        //         // Kakitangan information
        //         $kakitangan = $kakitangans->first();

        //         // Audit data for kakitangan
        //         $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()
        //             ->with([
        //                 'kakitangan' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'wilayah' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'cawangan' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'bahagian' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'jabatan' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'unit' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'jenisAudit' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'skopSemakan' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'skopKriteria' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'aktivitiSemakan' => function ($query) {
        //                     $query->withTrashed();
        //                 },
        //                 'kriteriaKetidakpatuhan' => function ($query) {
        //                     $query->withTrashed();
        //                 }
        //             ])->get();

        //         return response()->json([
        //             'maklumatKakitangan' => [
        //                 'id' => $kakitangan->id,
        //                 'idKakitangan' => $kakitangan->idKakitangan,
        //                 'namaKakitangan' => $kakitangan->namaKakitangan,
        //             ],
        //             'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
        //         ], 200);
        //     } else {
        //         return response()->json(['error' => 'Tiada Maklumat Kakitangan Ditemui'], 400);
        //     }
        // } else {
        //     return response()->json(['error' => 'Tiada medan data'], 400);
        // }
    // }
}
