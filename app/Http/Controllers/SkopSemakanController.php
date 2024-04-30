<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkopSemakan;

class SkopSemakanController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchSkopSemakanInput = $request->skopSemakanInput;

        if($searchSkopSemakanInput) {
            // Get skopSemakanInput based on searchSkopSemakanInput
            $skopSemakans = SkopSemakan::where('namaSkopSemakan', 'LIKE', '%' . $searchSkopSemakanInput . '%')
                ->paginate(10);

            return response()->json(['data' => $skopSemakans]);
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
        $skopSemakans = SkopSemakan::paginate(10);

        return response()->json($skopSemakans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'namaSkopSemakan' => ['required', 'string', 'max:255'],
        ]);

        $existingSkopSemakan = SkopSemakan::where('namaSkopSemakan', strtoupper($request->namaSkopSemakan))->first();

        if($existingSkopSemakan) {
            return response()->json(['error' => 'Tidak dapat merekodkan skop semakan ini. ' . strtoupper($request->namaSkopSemakan) . ' telah wujud.'], 400);
        } else {
            $skopSemakan = strtoupper($validateData['namaSkopSemakan']);

            $skopSemakan = SkopSemakan::create([
                'namaSkopSemakan' => $skopSemakan,
            ]);
        }

        return response()->json(['success' => 'Skop Semakan Berjaya Ditambah', 'data' => $skopSemakan], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $skopSemakanId)
    {
        $skopSemakan = SkopSemakan::find($skopSemakanId);

        if($skopSemakan) {
            // Check changes in request
            $request->validate([
                'namaSkopSemakan' => ['required', 'string', 'max:255'],
            ]);

            $requestData = [
                'namaSkopSemakan' => strtoupper($request->namaSkopSemakan),
            ];

            $currentData = [
                'namaSkopSemakan' => $skopSemakan->namaSkopSemakan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            // Check if the updated data matches any other row
            $existingSkopSemakan = SkopSemakan::where('id', '!=', $skopSemakanId)
            ->where('namaSkopSemakan', $request->namaSkopSemakan)
            ->first();

            if ($existingSkopSemakan) {
                return response()->json(['error' => 'Tidak dapat merekodkan skop semakan ini. Skop semakan ' . strtoupper($request->namaSkopSemakan) . ' telah wujud.'], 400);
            }

            // Apply changes and save
            $skopSemakan->fill($requestData);
            $skopSemakan->save();

            return response()->json(['success' => 'Skop semakan berjaya dikemas kini.', 'data' => $skopSemakan], 200);
            } else {
                return response()->json(['error' => 'Skop semakan tidak ditemui.'], 400);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $skopSemakanId)
    {
        $skopSemakan = SkopSemakan::find($skopSemakanId);

        if($skopSemakan) {
            return response()->json(['success' => 'Maklumat skop semakan berjaya dipadam', 'data' => SkopSemakan::destroy(($skopSemakanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat skop semakan tidak ditemui'], 404);
        }
    }

    /**
     * Display skop semakan data to the front end.
    */
    public function getSkopSemakan()
    {
        $skopSemakans = SkopSemakan::all();

        return response()->json($skopSemakans);
    }
}
