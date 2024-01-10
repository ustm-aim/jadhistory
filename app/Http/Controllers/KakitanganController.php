<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kakitangan;

class KakitanganController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchKakitanganInput = $request->kakitanganInput;

        if($searchKakitanganInput) {
            // Get kakitangan based on searchKakitanganInput
            $kakitangans = Kakitangan::where('namaKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
                ->orWhere('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
                ->with('wilayah', 'cawangan', 'bahagian', 'jabatan', 'unit')
                ->paginate(10);
                
            return response()->json(['data' => $kakitangans]);
        }
        else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kakitangans = Kakitangan::with('wilayah', 'cawangan', 'bahagian', 'jabatan', 'unit')->paginate(10);

        return response()->json($kakitangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Perlu buat unique untuk id. Check existing dah ada ke belum
        $request->validate([
            'wilayahId' => ['required'],
            'cawanganId' => ['required'],
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'unitId' => ['required'],
            'namaKakitangan' => ['required', 'string', 'max:255'],
            'idKakitangan' => ['required', 'string', 'max:255'],
            'jawatanKakitangan' => ['required', 'string', 'max:255'],
        ]);

        $kakitangan = Kakitangan::create([
            'wilayahId' => $request->wilayahId,
            'cawanganId' => $request->cawanganId,
            'bahagianId' => $request->bahagianId,
            'jabatanId' => $request->jabatanId,
            'unitId' => $request->unitId,
            'namaKakitangan' => $request->namaKakitangan,
            'idKakitangan' => $request->idKakitangan,
            'jawatanKakitangan' => $request -> jawatanKakitangan,
        ]);

        return response()->json(['success' => 'Kakitangan Berjaya Ditambah', 'data' => $kakitangan], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kakitanganId)
    {
        $kakitangan = Kakitangan::find($kakitanganId);

        if($kakitangan) {
            // Check changes in request
            $requestData = $request->only(['wilayahId', 'cawanganId', 'bahagianId', 'jabatanId', 'unitId', 'namaKakitangan', 'idKakitangan', 'jawatanKakitangan']);
            $currentData = [
                'wilayahId' => $kakitangan->wilayahId,
                'cawanganId' => $kakitangan->cawanganId,
                'bahagianId' => $kakitangan->bahagianId,
                'jabatanId' => $kakitangan->jabatanId,
                'unitId' => $kakitangan->unitId,
                'namaKakitangan' => $kakitangan->namaKakitangan,
                'idKakitangan' => $kakitangan->idKakitangan,
                'jawatanKakitangan' => $kakitangan-> jawatanKakitangan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                // Check existing kakitangan 
                $kakitanganExisted = Kakitangan::where('namaKakitangan', $request->namaKakitangan)
                    ->orWhere('idKakitangan', $request->idKakitangan)
                    ->first();

                if($kakitanganExisted) {
                    return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. Nama kakitangan atau ID kakitangan telah wujud.'], 400);
                }
                else {
                    $request->validate([
                        'wilayahId' => ['required'],
                        'cawanganId' => ['required'],
                        'bahagianId' => ['required'],
                        'jabatanId' => ['required'],
                        'unitId' => ['required'],
                        'namaKakitangan' => ['required', 'string', 'max:255'],
                        'idKakitangan' => ['required', 'string', 'max:255'],
                        'jawatanKakitangan' => ['required', 'string', 'max:255'],                    
                    ]);

                    $kakitangan->fill($request->only(['wilayahId', 'cawanganId', 'bahagianId', 'jabatanId', 'unitId', 'namaKakitangan', 'idKakitangan', 'jawatanKakitangan']));
                    $kakitangan->save();

                    return response()->json(['success' => 'Kakitangan berjaya dikemas kini.', 'data' => $kakitangan], 200);   
                }
            }
        }
        else {
            return response()->json(['error' => 'Kakitangan tidak ditemui.'], 400);   
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kakitanganId)
    {
        $kakitangan = Kakitangan::find($kakitanganId);

        if($kakitangan) {
            return response()->json(['success' => 'Maklumat kakitangan berjaya dipadam', 'data' => Kakitangan::destroy(($kakitanganId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat kakitangan tidak ditemui'], 404);
        }
    }
}
