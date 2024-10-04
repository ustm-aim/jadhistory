<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;

class LaporanController extends Controller
{
    /**
     * Display list of laporan.
     */
    public function index()
    {
        $audits = Audit::with([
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
        ])
        ->get();

        return response()->json($audits, 200);
    }

    /**
     * Search for ketidakpatuhan kakitangan.
     */
    public function search(Request $request)
    {
        $searchKetidakpatuhanKakitanganInput = $request->all();
    
        // Build the query based on provided input request
        $query = Audit::query();
    
        foreach ($searchKetidakpatuhanKakitanganInput as $key => $value) {
            if ($value !== null && $value !== '') {
                $query->where($key, '=', $value);
            }
        }
    
        // Get the audits based on the provided search filter
        $audits = $query->paginate(10);
    
        // Check if there are any matching records
        if ($audits->isEmpty()) {
            return response()->json(['error' => 'Tiada rekod laporan ketidakpatuhan ditemui'], 400);
        }
    
        return response()->json($audits);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
