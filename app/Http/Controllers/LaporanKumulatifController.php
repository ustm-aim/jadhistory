<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\Risiko;

class LaporanKumulatifController extends Controller
{
    /**
     * Display list of laporan kumulatif ketidakpatuhan.
     */
    public function indexKetidakpatuhan()
    {
        $audits = Audit::with([
            'kakitangan' => function ($query) {
                $query->withTrashed();
            },
            'jawatan' => function ($query) {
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
            },
            'auditPeringatans' => fn($query) => $query->select(
                'id', 
                'auditId', 
                'notisPeringatanFile', 
                'notisPeringatanPath',
                'tarikhSuratDikeluarkan', 
                'peringkat'
            ),
        ])->get();

        return response()->json($audits, 200);
    }

    /**
     * Display list of laporan kumulatif ketidakpatuhan.
     */
    public function indexRisikoTinggi()
    {
        $risikos = Risiko::with([
            'kakitangan' => function ($query) {
                $query->withTrashed();
            },
            'jawatan' => function ($query) {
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
            'risikoPeringatans' => fn($query) => $query->select(
                'id', 
                'risikoId', 
                'notisPeringatanFile', 
                'notisPeringatanPath',
                'tarikhSuratDikeluarkan', 
                'peringkat'
            ),
        ])->get();

        return response()->json($risikos, 200);
    }

    /**
     * Search for ketidakpatuhan kakitangan.
     */
    // public function search(Request $request)
    // {
    //     $searchKetidakpatuhanKakitanganInput = $request->all();

    //     // Build the query based on provided input request
    //     $query = Audit::query();

    //     foreach ($searchKetidakpatuhanKakitanganInput as $key => $value) {
    //         if ($value !== null && $value !== '') {
    //             $query->where($key, '=', $value);
    //         }
    //     }

    //     // Get the audits based on the provided search filter
    //     $audits = $query->paginate(10);

    //     // Check if there are any matching records
    //     if ($audits->isEmpty()) {
    //         return response()->json(['error' => 'Tiada rekod laporan ketidakpatuhan ditemui'], 400);
    //     }

    //     return response()->json($audits);
    // }
}
