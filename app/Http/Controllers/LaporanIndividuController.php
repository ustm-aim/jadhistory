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
    public function index(Request $request, string $idKakitangan)
    {
        $kakitangan = Kakitangan::find($idKakitangan);
        dd($kakitangan);

        \Log::info('Incoming request data:', $request->all());

        try {
            // Validate input
            $validatedData = $request->validate([
                'idKakitangan' => ['required', 'string'],
            ]);

            \Log::info('Validated data:', $validatedData);

            // Query using idKakitangan only
            $audits = Audit::where('kakitanganId', $validatedData['idKakitangan'])->get();

            // Convert the collection to an array for logging
            \Log::info('Query results:', $audits->toArray());

            // Check if results are empty
            if ($audits->isEmpty()) {
                return response()->json(['message' => 'No audits found'], 404);
            }

            return response()->json($audits, 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error:', ['errors' => $e->errors()]);
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error fetching audits:', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
            ], 500);
        }
    }




    /**
     * Search through storage.
     */

    public function search(Request $request)
    {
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
                'catatanAudit' => strtoupper($request->catatanAudit ?? 'N/A'), // Default to 'N/A' if not provided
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
