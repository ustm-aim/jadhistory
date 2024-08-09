<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cawangan;

class CawanganController extends Controller
{

    public function search(Request $request) {
        // Get search input request
        $searchCawanganInput = $request->cawanganInput;
        $wilayahId = $request->wilayahId;

        // initialize query builder
        $query = Cawangan::query();

        // check if cawanganInput is present
        if($searchCawanganInput) {
            $query->where('namaCawangan', 'LIKE', '%' . $searchCawanganInput . '%');
        }

        // check if wilayahId is present
        if($wilayahId) {
            $query->where('wilayahId', $wilayahId);
        }

        // include related wilayah data
        $query->with('wilayah');

        $cawangans = $query->paginate(10);

        if($cawangans->isNotEmpty()) {
            return response()->json(['data' => $cawangans]);
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cawangans = Cawangan::with('wilayah')->get();

        return response()->json($cawangans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'wilayahId' => ['required'],
            'namaCawangan' => ['required', 'string', 'max:255'],
        ]);

        $existingCawangan = Cawangan::where('namaCawangan', strtoupper($request->namaCawangan))->first();

        if($existingCawangan) {
            return response()->json(['error' => 'Tidak dapat merekodkan cawangan ini. ' . strtoupper($request->namaCawangan) . ' telah wujud.'], 400);
        } else {
            $cawangan = Cawangan::create([
                'wilayahId' => $request->wilayahId,
                'namaCawangan' => strtoupper($request->namaCawangan),
            ]);
        }

        return response()->json(['success' => 'Cawangan berjaya ditambah', 'data' => $cawangan], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $cawanganId)
    {
        $cawangan = Cawangan::find($cawanganId);

        if($cawangan) {
            // Check changes in request
            $requestData = $request->only(['wilayahId', 'namaCawangan']);
            $currentData = [
                'wilayahId' => $cawangan->wilayahId,
                'namaCawangan' => $cawangan->namaCawangan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                // Check existing cawangan
                $request->validate([
                    'wilayahId' => ['sometimes','required','exists:wilayahs,id'],
                    'namaCawangan' => ['sometimes','required', 'string', 'max:255'],
                ]);

                // Check if the updated data matches any other row
                $existingCawangan = Cawangan::where('id', '!=', $cawanganId)
                ->where('namaCawangan', $request->namaCawangan)
                ->first();

                if($existingCawangan) {
                    return response()->json(['error' => 'Tidak dapat merekodkan cawangan ini. Cawangan ' . strtoupper($request->namaCawangan) . ' telah wujud.'], 400);
                }

                // Apply changes and save
                $cawangan->fill([
                    'wilayahId' => $request ->wilayahId,
                    'namaCawangan' => strtoupper($request->namaCawangan),
                ]);
                $cawangan->save();

                return response()->json(['success' => 'Cawangan berjaya dikemas kini.', 'data' => $cawangan], 200);
            }
        }
        else {
            return response()->json(['error' => 'Cawangan tidak ditemui.'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $cawanganId)
    {
        $cawangan = Cawangan::find($cawanganId);

        if($cawangan) {
            return response()->json(['success' => 'Maklumat cawangan berjaya dipadam', 'data' => Cawangan::destroy(($cawanganId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat cawangan tidak ditemui'], 404);
        }
    }

    public function getCawangan() {
        $cawangans = Cawangan::all();

        return response()->json($cawangans);
    }
}
