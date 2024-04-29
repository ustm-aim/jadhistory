<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahagian;

class BahagianController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchBahagianInput = $request->bahagianInput;

        if($searchBahagianInput) {
            // Get bahagianInput based on searchBahagianInput
            $bahagians = Bahagian::where('namaBahagian', 'LIKE', '%' . $searchBahagianInput . '%')
                ->paginate(10);

            return response()->json(['data' => $bahagians]);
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
        $bahagians = Bahagian::paginate(10);

        return response()->json($bahagians);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'namaBahagian' => ['required', 'string', 'max:255'],
        ]);

        $existingBahagian = Bahagian::where('namaBahagian', strtoupper($request->namaBahagian))->first();

        if($existingBahagian) {
            return response()->json(['error' => 'Tidak dapat merekodkan bahagian ini. ' . strtoupper($request->namaBahagian) . ' telah wujud.'], 400);
        } else {
            $bahagian = strtoupper($validateData['namaBahagian']);

            $bahagian = Bahagian::create([
                'namaBahagian' => $request->namaBahagian,
            ]);
        }

        return response()->json(['success' => 'Bahagian Berjaya Ditambah', 'data' => $bahagian], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $bahagianId)
    {
        $bahagian = Bahagian::find($bahagianId);

        if($bahagian) {
            // Check changes in request
            $request->validate([
                'namaBahagian' => ['required', 'string', 'max:255'],
            ]);

            $requestData = [
                'namaBahagian' => strtoupper($request->namaBahagian),
            ];

            $currentData = [
                'namaBahagian' => $bahagian->namaBahagian,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            // Check if the updated data matches any other row
            $existingBahagian = Bahagian::where('id', '!=', $bahagianId)
            ->where('namaBahagian', $request->namaBahagian)
            ->first();

            if ($existingBahagian) {
                return response()->json(['error' => 'Tidak dapat merekodkan bahagian ini. Bahagian ' . strtoupper($request->namaBahagian) . ' telah wujud.'], 400);
            }

            // Apply changes and save
            $bahagian->fill($request->only(['namaBahagian']));
            $bahagian->save();

            return response()->json(['success' => 'Bahagian berjaya dikemas kini.', 'data' => $bahagian], 200);
            } else {
                return response()->json(['error' => 'Bahagian tidak ditemui.'], 400);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $bahagianId)
    {
        $bahagian = Bahagian::find($bahagianId);

        if($bahagian) {
            return response()->json(['success' => 'Maklumat bahagian berjaya dipadam', 'data' => Bahagian::destroy(($bahagianId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat bahagian tidak ditemui'], 404);
        }
    }

    /**
     * Display bahagian data to the front end.
    */
    public function getBahagian()
    {
        $bahagians = Bahagian::all();

        return response()->json($bahagians);
    }
}
