<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    public function search(Request $request) {
        // Validate the request data
        $searchUnitInput = $request->validate([
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'namaUnit' => ['required', 'string', 'max:255'],
        ]);

        // Check if validation passes
        if ($searchUnitInput) {
            // Get units based on searchUnitInput
            $units = Unit::where('bahagianId', $request->bahagianId)
                ->where('jabatanId', $request->jabatanId)
                ->where('namaUnit', 'LIKE', '%' . $request->namaUnit . '%')
                ->paginate(10);

            return response()->json(['data' => $units]);
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = Unit::with('jabatan', 'jabatan.bahagian')->paginate(10);

        return response()->json($units);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'bahagianId' => ['required'],
            'jabatanId' => ['required'],
            'namaUnit' => ['required', 'string', 'max:255'],
        ]);

        $existingUnit = Unit::where('namaUnit', strtoupper($request->namaUnit))->first();

        if($existingUnit) {
            return response()->json(['error' => 'Tidak dapat merekodkan unit ini. ' . strtoupper($request->namaUnit) . ' telah wujud.'], 400);
        } else {
            $unit = Unit::create([
                'bahagianId' => $request->bahagianId,
                'jabatanId' => $request->jabatanId,
                'namaUnit' => strtoupper($request->namaUnit),
            ]);
        }

        return response()->json(['success' => 'Unit Berjaya Ditambah', 'data' => $unit], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $unitId)
    {
        $unit = Unit::find($unitId);

        if($unit) {
            // Check changes in request
            $requestData = $request->only(['bahagianId', 'jabatanId', 'namaUnit']);
            $currentData = [
                'bahagianId' => $unit->bahagianId,
                'jabatanId' => $unit->jabatanId,
                'namaUnit' => $unit->namaUnit,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                // Check existing unit
                $unitExisted = Unit::where('namaUnit', $request->namaUnit)->first();

                if($unitExisted) {
                    return response()->json(['error' => 'Tidak dapat merekodkan unit ini. Unit ' . strtoupper($request->namaUnit) . ' telah wujud.'], 400);
                }
                else {
                    $request->validate([
                        'bahagianId' => ['required'],
                        'jabatanId' => ['required'],
                        'namaUnit' => ['required', 'string', 'max:255'],
                    ]);

                    $unit->fill($request->only(['bahagianId', 'jabatanId', 'namaUnit']));
                    $unit->save();

                    return response()->json(['success' => 'Unit berjaya dikemas kini.', 'data' => $unit], 200);
                }
            }
        }
        else {
            return response()->json(['error' => 'Unit tidak ditemui.'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $unitId)
    {
        $unit = Unit::find($unitId);

        if($unit) {
            return response()->json(['success' => 'Maklumat unit berjaya dipadam', 'data' => Unit::destroy(($unitId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat unit tidak ditemui'], 404);
        }
    }

    public function getUnit()
    {
        $units = Unit::all();

        return response()->json($units);
    }
}
