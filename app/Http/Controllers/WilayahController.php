<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wilayah;

class WilayahController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchWilayahInput = $request->wilayahInput;

        if($searchWilayahInput) {
            // Get wilayahInput based on searchWilayahInput
            $wilayahs = Wilayah::where('namaWilayah', 'LIKE', '%' . $searchWilayahInput . '%')
                ->paginate(10);

            return response()->json(['data' => $wilayahs]);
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
        $wilayahs = Wilayah::paginate(10);

        return response()->json($wilayahs);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'namaWilayah' => ['required', 'string', 'max:255'],
        ]);

        $existingWilayah = Wilayah::where('namaWilayah', strtoupper($request->namaWilayah))->first();

        if($existingWilayah) {
            return response()->json(['error' => 'Tidak dapat merekodkan Wilayah ini. ' . strtoupper($request->namaWilayah) . ' telah wujud.'], 400);
        } else {
            $wilayah = strtoupper($validateData['namaWilayah']);

            $wilayah = Wilayah::create([
                'namaWilayah' => $wilayah,
            ]);
        }

        return response()->json(['success' => 'Wilayah Berjaya Ditambah', 'data' => $wilayah], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $wilayahId)
    {
        $wilayah = Wilayah::find($wilayahId);

        if($wilayah) {
            // Check changes in request
            $request->validate([
                'namaWilayah' => ['required', 'string', 'max:255'],
            ]);

            $requestData = [
                'namaWilayah' => strtoupper($request->namaWilayah),
            ];

            $currentData = [
                'namaWilayah' => $wilayah->namaWilayah,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            // Check if the updated data matches any other row
            $existingWilayah = Wilayah::where('id', '!=', $wilayahId)
            ->where('namaWilayah', $request->namaWilayah)
            ->first();

            if ($existingWilayah) {
                return response()->json(['error' => 'Tidak dapat merekodkan wilayah ini. Wilayah ' . strtoupper($request->namaWilayah) . ' telah wujud.'], 400);
            }

            // Apply changes and save
            $wilayah->fill($requestData);
            $wilayah->save();

            return response()->json(['success' => 'Wilayah berjaya dikemas kini.', 'data' => $wilayah], 200);
            } else {
                return response()->json(['error' => 'Wilayah tidak ditemui.'], 400);
            }
        //     else {
        //         // Check existing wilayah
        //         $wilayahExisted = Wilayah::where('namawilayah', $request->namaWilayah)->first();

        //         if($wilayahExisted) {
        //             return response()->json(['error' => 'Tidak dapat merekodkan wilayah ini. Wilayah ' . strtoupper($request->namaWilayah) . ' telah wujud.'], 400);
        //         }
        //         else {
        //             $request->validate([
        //                 'namaWilayah' => ['required', 'string', 'max:255'],
        //             ]);

        //             $wilayah->fill($request->only(['namaWilayah']));
        //             $wilayah->save();

        //             return response()->json(['success' => 'Wilayah berjaya dikemas kini.', 'data' => $wilayah], 200);
        //         }
        //     }
        // }
        // else {
        //     return response()->json(['error' => 'Wilayah tidak ditemui.'], 400);
        // }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $wilayahId)
    {
        $wilayah = Wilayah::find($wilayahId);

        if($wilayah) {
            return response()->json(['success' => 'Maklumat wilayah berjaya dipadam', 'data' => Wilayah::destroy(($wilayahId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat wilayah tidak ditemui'], 404);
        }
    }

    /**
     * Display wilayah data to the front end.
    */
    public function getWilayah()
    {
        $wilayahs = Wilayah::all();

        return response()->json($wilayahs);
    }
}
