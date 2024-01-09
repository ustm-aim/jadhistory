<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaKetidakpatuhan;

class KriteriaKetidakpatuhanController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchKriteriaKetidakpatuhanInput = $request->kriteriaKetidakpatuhanInput;

        if($searchKriteriaKetidakpatuhanInput) {
            // Get kriteria ketidakpatuhan based on searchKriteriaKetidakpatuhanInput
            $kriteriaKetidakpatuhans = KriteriaKetidakpatuhan::join('skop_kriterias', 'kriteria_ketidakpatuhans.skopKriteriaId', '=', 'skop_kriterias.id')
                ->where('skop_kriterias.namaSkopKriteria', 'LIKE', '%' . $searchKriteriaKetidakpatuhanInput . '%')
                ->orWhere('kriteria_ketidakpatuhans.kodKriteriaKetidakpatuhan', 'LIKE', '%' . $searchKriteriaKetidakpatuhanInput . '%')
                ->paginate(10);
                
            return response()->json(['data' => $kriteriaKetidakpatuhans]);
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
        $kriteriaKetidakpatuhans = KriteriaKetidakpatuhan::with('skopKriteria')->paginate(10);

        return response()->json($kriteriaKetidakpatuhans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'skopKriteriaId' => ['required'],
            'kodKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
            'namaKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
        ]);

        $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
            'skopKriteriaId' => $request->skopKriteriaId,
            'kodKriteriaKetidakpatuhan' => $request->kodKriteriaKetidakpatuhan,
            'namaKriteriaKetidakpatuhan' => $request->namaKriteriaKetidakpatuhan,
        ]);

        return response()->json(['success' => 'Kriteria Ketidakpatuhan Berjaya Ditambah', 'data' => $kriteriaKetidakpatuhan], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kriteriaKetidakpatuhanId)
    {
        $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::find($kriteriaKetidakpatuhanId);
       
        if($kriteriaKetidakpatuhan) {
            // Check changes in request
            $requestData = $request->only(['skopKriteriaId', 'kodKriteriaKetidakpatuhan', 'namaKriteriaKetidakpatuhan']);
            $currentData = [
                'skopKriteriaId' => $kriteriaKetidakpatuhan->skopKriteriaId,
                'kodKriteriaKetidakpatuhan' => $kriteriaKetidakpatuhan->kodKriteriaKetidakpatuhan,
                'namaKriteriaKetidakpatuhan' =>$kriteriaKetidakpatuhan->namaKriteriaKetidakpatuhan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                // Check existing kod kriteria ketidakpatuhan   
                $kriteriaKetidakpatuhanExisted = KriteriaKetidakpatuhan::where('kodKriteriaKetidakpatuhan', $request->kodKriteriaKetidakpatuhan)->first();

                if($kriteriaKetidakpatuhanExisted) {
                    return response()->json(['error' => 'Tidak dapat merekodkan kriteria ketidakpatuhan ini. Kod kriteria ketidakaptuhan ' . strtoupper($request->kodKriteriaKetidakpatuhan) . ' telah wujud.'], 400);
                }
                else {
                    $request->validate([
                        'skopKriteriaId' => ['required'],
                        'kodKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
                        'namaKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
                    ]);

                    $kriteriaKetidakpatuhan->fill($request->only(['skopKriteriaId', 'kodKriteriaKetidakpatuhan', 'namaKriteriaKetidakpatuhan']));
                    $kriteriaKetidakpatuhan->save();

                    return response()->json(['success' => 'Kriteria ketidakpatuhan berjaya dikemas kini.', 'data' => $kriteriaKetidakpatuhan], 200);   
                }
            }
        }
        else {
            return response()->json(['error' => 'Kriteria Ketidakpatuhan tidak ditemui.'], 400);   
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kriteriaKetidakpatuhanId)
    {
        $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::find($kriteriaKetidakpatuhanId);

        if($kriteriaKetidakpatuhan) {
            return response()->json(['success' => 'Maklumat kriteria ketidakpatuhan berjaya dipadam', 'data' => KriteriaKetidakpatuhan::destroy(($kriteriaKetidakpatuhanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat kriteria ketidakpatuhan tidak ditemui'], 404);
        }
    }
}
