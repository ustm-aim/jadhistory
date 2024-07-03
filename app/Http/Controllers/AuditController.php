<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\Kakitangan;

class AuditController extends Controller
{
    /**
     * Search for audit list.
     */
    // public function search(Request $request) {
    //     // Get search input request
    //     $searchKakitanganInput = $request->searchKakitanganInput;

    //     if($searchKakitanganInput) {
    //         // Get kakitangan based on searchKakitanganInput
    //         $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
    //             ->orWhere('namaKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
    //             ->get();

    //         if ($kakitangans->count() > 1) {
    //             // Initialize an array to store kakitangan information
    //             $maklumatKakitangan = [];

    //             // Iterate over each Kakitangan and get information
    //             foreach ($kakitangans as $kakitangan) {
    //                 $maklumatKakitangan[] = [
    //                     'id' => $kakitangan->id,
    //                     'idKakitangan' => $kakitangan->idKakitangan,
    //                     'namaKakitangan' => $kakitangan->namaKakitangan,
    //                 ];
    //             }
    //             return response()->json($maklumatKakitangan);
    //         }
    //         elseif ($kakitangans->count() === 1) {
    //             // Kakitangan information
    //             $kakitangan = $kakitangans->first();

    //             // Audit data for kakitangan
    //             $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()->paginate(10);

    //             return response()->json([
    //                 'maklumatKakitangan' => [
    //                     'id' => $kakitangan->id,
    //                     'idKakitangan' => $kakitangan->idKakitangan,
    //                     'namaKakitangan' => $kakitangan->namaKakitangan,
    //                 ],
    //                 'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
    //             ]);
    //         }
    //         else {
    //             return response()->json(['error' => 'Tiada maklumat kakitangan ditemui'], 400);
    //         }
    //     }
    //     else {
    //         return response()->json(['error' => 'Tiada medan data'], 400);
    //     }
    // }

    /**
     * Display specified audit based on kakitanganId.
     */
    public function show(string $kakitanganId)
    {
        // Find kakitangan
        $kakitangan = Kakitangan::find($kakitanganId);

        if($kakitangan) {
            // Audit data for kakitangan
            $senaraiKetidakpatuhanKakitangan = $kakitangan->audits()
                ->with(
                    'kakitangan',
                    'wilayah',
                    'cawangan',
                    'bahagian',
                    'jabatan',
                    'unit',
                    'jenisAudit',
                    'skopKriteriaId',
                    'skopSemakanId',
                    'kriteriaKetidakpatuhanId'
                )->paginate(10);

            return response()->json([
                'maklumatKakitangan' => [
                    'idKakitangan' => $kakitangan->idKakitangan,
                    'namaKakitangan' => $kakitangan->namaKakitangan,
                ],
                'senaraiKetidakpatuhanKakitangan' => $senaraiKetidakpatuhanKakitangan,
            ]);
        }
        else {
            return response()->json(['error' => 'Tiada maklumat kakitangan ditemui'], 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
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
