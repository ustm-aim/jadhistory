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
            $kakitangans = Kakitangan::where('idKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
                ->orWhere('namaKakitangan', 'LIKE', '%' . $searchKakitanganInput . '%')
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
        // $kakitangans = Kakitangan::paginate(10);
        $kakitangans = Kakitangan::all();

        return response()->json($kakitangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Perlu buat unique untuk id. Check existing dah ada ke belum
        $validateData = $request->validate([
            'idKakitangan' => ['required', 'string', 'max:255'],
            'namaKakitangan' => ['required', 'string', 'max:255'],
        ]);

        $idKakitangan = strtoupper($validateData['idKakitangan']);
        $namaKakitangan = strtoupper($validateData['namaKakitangan']);

        $existingKakitangan = Kakitangan::where('idKakitangan', strtoupper($request->idKakitangan))->first();

        if ($existingKakitangan) {
            return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. ' . strtoupper($request->idKakitangan) . ' telah wujud.'], 400);
        } else {

            $kakitangan = Kakitangan::create([
                'idKakitangan' => $idKakitangan,
                'namaKakitangan' => $namaKakitangan,
            ]);

            return response()->json(['success' => 'Kakitangan Berjaya Ditambah', 'data' => $kakitangan], 200);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kakitanganId)
    {
        $kakitangan = Kakitangan::find($kakitanganId);

        if($kakitangan) {
            // Check changes in request
            $validateData = $request->validate([
                'namaKakitangan' => ['sometimes','required', 'string', 'max:255'],
                'idKakitangan' => ['sometimes','required', 'string', 'max:255'],
            ]);

            $idKakitangan = strtoupper($validateData['idKakitangan']);
            $namaKakitangan = strtoupper($validateData['namaKakitangan']);

            $requestData = [
                'namaKakitangan' => $namaKakitangan,
                'idKakitangan' => $idKakitangan,
            ];

            $currentData = [
                'namaKakitangan' => $kakitangan->namaKakitangan,
                'idKakitangan' => $kakitangan->idKakitangan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            // Check if the updated data matches any other row
            $existingKakitangan = Kakitangan::where('id', '!=', $kakitanganId)
            ->where('idKakitangan', $request->idKakitangan)
            ->first();

            if ($existingKakitangan) {
                return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. Kakitangan ' . strtoupper($request->idKakitangan) . ' telah wujud.'], 400);
            }

            // Apply changes and save
            $kakitangan->fill($requestData);
            $kakitangan->save();

            return response()->json(['success' => 'Kakitangan berjaya dikemas kini.', 'data' => $kakitangan], 200);
            } else {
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
