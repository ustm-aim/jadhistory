<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkopKriteria;

class SkopKriteriaController extends Controller
{
    public function search(Request $request) {

        $searchSkopKriteriaInput = $request->validate([
            'skopSemakanId' => ['required'],
            'namaSkopKriteria' => ['required', 'string', 'max:255'],
        ]);

        // Get search input request
       $searchSkopKriteriaInput = $request->skopKriteriaInput;

        if($searchSkopKriteriaInput) {
            // Get skopKriteriaInput based on searchSkopKriteriaInput
            $skopKriterias = SkopKriteria::where('skopSemakanId', $request->skopSemakanId)
                ->where('namaSkopKriteria', 'LIKE', '%' . $request->namaSkopKriteria . '%')
                ->paginate(10);

            return response()->json(['data' => $skopKriterias]);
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
        $skopKriterias = SkopKriteria::with('skopSemakan')->get();

        return response()->json($skopKriterias);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'skopSemakanId' => ['required'],
            'namaSkopKriteria' => ['required', 'string', 'max:255'],
        ]);

        $existingSkopKriteria = SkopKriteria::where('skopSemakanId', $request->skopSemakanId)
        ->where('namaSkopKriteria', strtoupper($request->namaSkopKriteria))
        ->exists();

        if($existingSkopKriteria) {
            return response()->json(['error' => 'Tidak dapat merekodkan skop kriteria ini. ' . strtoupper($request->namaSkopKriteria) . ' telah wujud.'], 400);
        } else {
            $skopKriteria = strtoupper($validateData['namaSkopKriteria']);

            $skopKriteria = SkopKriteria::create([
                'skopSemakanId' => $request->skopSemakanId,
                'namaSkopKriteria' => strtoupper($request->namaSkopKriteria),
            ]);
        }

        return response()->json(['success' => 'Skop kriteria berjaya ditambah', 'data' => $skopKriteria], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $skopKriteriaId)
    {
        $skopKriteria = SkopKriteria::find($skopKriteriaId);

        if($skopKriteria) {
            // Check changes in request
            $requestData = $request->only(['skopSemakanId','namaSkopKriteria']);
            $currentData = [
                'skopSemakanId' => $skopKriteria->skopSemakanId,
                'namaSkopKriteria' => $skopKriteria->namaSkopKriteria,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                $request->validate([
                    'skopSemakanId' => ['sometimes','required', 'exists:skop_semakans,id'],
                    'namaSkopKriteria' => ['sometimes','required', 'string', 'max:255'],
                ]);

                // Check if the updated data matches any other row
                $existingSkopKriteria = SkopKriteria::where('skopSemakanId', $request->skopSemakanId)
                ->where('namaSkopKriteria', strtoupper($request->namaSkopKriteria))
                ->where('id', '!=', $skopKriteria->id)
                ->first();

                if($existingSkopKriteria) {
                    return response()->json(['error' => 'Tidak dapat merekodkan skop kriteria ini. Skop kriteria ' . strtoupper($request->namaSkopKriteria) . ' telah wujud.'], 400);
                }

                // Apply changes and save
                $skopKriteria->fill([
                    'skopSemakanId' => $request -> skopSemakanId,
                    'namaSkopKriteria' => strtoupper($request -> namaSkopKriteria),
                ]);
                $skopKriteria->save();

                return response()->json(['success' => 'Skop kriteria berjaya dikemas kini.', 'data' => $skopKriteria], 200);
            }
        }
        else {
            return response()->json(['error' => 'Skop kriteria tidak ditemui.'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $skopKriteriaId)
    {
        $skopKriteria = SkopKriteria::find($skopKriteriaId);

        if($skopKriteria) {
            return response()->json(['success' => 'Maklumat skop kriteria berjaya dipadam', 'data' => SkopKriteria::destroy(($skopKriteriaId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat skop kriteria tidak ditemui'], 404);
        }
    }

    /**
     * Display skop kriteria data to the front end.
    */
    public function getSkopKriteria()
    {
        $skopKriterias = SkopKriteria::all();

        return response()->json($skopKriterias);
    }
}
