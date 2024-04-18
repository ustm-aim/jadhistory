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
        $kakitangans = Kakitangan::paginate(10);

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

        $existingKakitangan = Kakitangan::where('idKakitangan', strtoupper($request->idKakitangan))->first();

        if ($existingKakitangan) {
            return response()->json(['error' => 'Tidak dapat merekodkan bahagian ini. ' . strtoupper($request->idKakitangan) . ' telah wujud.'], 400);
        } else {

            $idKakitangan = strtoupper($validateData['idKakitangan']);
            $namaKakitangan = strtoupper($validateData['namaKakitangan']);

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
    // public function update(Request $request, string $kakitanganId)
    // {
    //     $kakitangan = Kakitangan::find($kakitanganId);

    //     if($kakitangan) {
    //         // Check changes in request
    //         $requestData = $request->only(['namaKakitangan', 'idKakitangan']);
    //         $currentData = [
    //             'namaKakitangan' => $kakitangan->namaKakitangan,
    //             'idKakitangan' => $kakitangan->idKakitangan,
    //         ];

    //         if (empty(array_diff_assoc($requestData, $currentData))) {
    //             return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
    //         }
    //         else {
    //             // Check existing kakitangan
    //             $kakitanganExisted = Kakitangan::where('namaKakitangan', $request->namaKakitangan)
    //                 ->orWhere('idKakitangan', $request->idKakitangan)
    //                 ->first();

    //             if($kakitanganExisted) {
    //                 return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. Nama kakitangan atau ID kakitangan telah wujud.'], 400);
    //             }
    //             else {
    //                 $request->validate([
    //                     'namaKakitangan' => ['sometimes','required', 'string', 'max:255'],
    //                     'idKakitangan' => ['sometimes','required', 'string', 'max:255'],
    //                 ]);

    //                 $kakitangan->fill($request->only(['namaKakitangan', 'idKakitangan']));
    //                 $kakitangan->save();

    //                 return response()->json(['success' => 'Kakitangan berjaya dikemas kini.', 'data' => $kakitangan], 200);
    //             }
    //         }
    //     }
    //     else {
    //         return response()->json(['error' => 'Kakitangan tidak ditemui.'], 400);
    //     }
    // }

    // public function update(Request $request, string $kakitanganId)
    // {
    //     $kakitangan = Kakitangan::find($kakitanganId);

    //     $requestData = $request->only(['namaKakitangan', 'idKakitangan']);
    //     $currentData = [
    //         'namaKakitangan' => $kakitangan->namaKakitangan,
    //         'idKakitangan' => $kakitangan->idKakitangan,
    //     ];

    //     if (empty(array_diff_assoc($requestData, $currentData))) {
    //         return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
    //     }

    //     $kakitanganExisted = Kakitangan::where('namaKakitangan', $request->namaKakitangan)
    //             ->orWhere('idKakitangan', $request->idKakitangan)
    //             ->first();

    //     if($kakitanganExisted) {
    //         return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. Nama kakitangan atau ID kakitangan telah wujud.'], 400);
    //     }

    //     if (!$kakitangan) {
    //         return response()->json(['error' => 'Kakitangan tidak ditemui.'], 400);
    //     }

    //     // Validate the incoming request data
    //     $request->validate([
    //         'namaKakitangan' => ['sometimes', 'required', 'string', 'max:255'],
    //         'idKakitangan' => ['sometimes', 'required', 'string', 'max:255'],
    //     ]);

    //     // Update only the fields that are provided in the request
    //     $kakitangan->fill($request->only(['namaKakitangan', 'idKakitangan']));
    //     $kakitangan->save();

    //     return response()->json(['success' => 'Kakitangan berjaya dikemas kini.', 'data' => $kakitangan], 200);
    // }

    public function update(Request $request, string $kakitanganId)
{
    // Find the Kakitangan by ID
    $kakitangan = Kakitangan::find($kakitanganId);

    // If Kakitangan not found, return error response
    if (!$kakitangan) {
        return response()->json(['error' => 'Kakitangan tidak ditemui.'], 404);
    }

    // Validate the incoming request data
    $request->validate([
        'namaKakitangan' => ['sometimes', 'required', 'string', 'max:255'],
        'idKakitangan' => ['sometimes', 'required', 'string', 'max:255'],
    ]);

    // Extract the request data
    $requestData = $request->only(['namaKakitangan', 'idKakitangan']);

    // Check if any changes have been made
    if (empty(array_diff_assoc($requestData, $kakitangan->toArray()))) {
        return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
    }

    // Check if Kakitangan with the same namaKakitangan or idKakitangan already exists
    if (isset($requestData['namaKakitangan'])) {
        $kakitanganExisted = Kakitangan::where('namaKakitangan', $request->namaKakitangan)
            ->where('id', '!=', $kakitangan->id) // Exclude the current Kakitangan
            ->first();

        if ($kakitanganExisted) {
            return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. Nama kakitangan telah wujud.'], 400);
        }
    }

    if (isset($requestData['idKakitangan'])) {
        $kakitanganExisted = Kakitangan::where('idKakitangan', $request->idKakitangan)
            ->where('id', '!=', $kakitangan->id) // Exclude the current Kakitangan
            ->first();

        if ($kakitanganExisted) {
            return response()->json(['error' => 'Tidak dapat merekodkan kakitangan ini. ID kakitangan telah wujud.'], 400);
        }
    }

    // Update only the fields that are provided in the request
    if (isset($requestData['namaKakitangan'])) {
        $kakitangan->namaKakitangan = $requestData['namaKakitangan'];
    }

    if (isset($requestData['idKakitangan'])) {
        $kakitangan->idKakitangan = $requestData['idKakitangan'];
    }

    // Save the changes
    $kakitangan->save();

    return response()->json(['success' => 'Kakitangan berjaya dikemas kini.', 'data' => $kakitangan], 200);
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
