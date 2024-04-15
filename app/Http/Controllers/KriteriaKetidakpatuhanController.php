<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaKetidakpatuhan;

class KriteriaKetidakpatuhanController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchKriteriaKetidakpatuhanInput = $request->validate([
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'aktivitiSemakanId'  => ['required', 'string', 'max:255'],
            'namaKriteriaKetidakpatuhan'  => ['required', 'string', 'max:255'],
        ]);

        if($searchKriteriaKetidakpatuhanInput) {
            // Get kriteria ketidakpatuhan based on searchKriteriaKetidakpatuhanInput
            $kriteriaKetidakpatuhans = KriteriaKetidakpatuhan::where('skopSemakanId', $request->skopSemakanId)
            ->where('skopKriteriaId', $request->skopKriteriaId)
            ->where('aktivitiSemakanId', $request->aktivitiSemakanId)
            ->where('namaKriteriaKetidakpatuhan', 'LIKE', '%' . $request->namaKriteriaKetidakpatuhan . '%')
            ->paginate(10);

            return response()->json(['data' => $kriteriaKetidakpatuhans]);
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteriaKetidakpatuhans = KriteriaKetidakpatuhan::with('aktivitiSemakan.skopKriteria.skopSemakan')->paginate(10);

        return response()->json($kriteriaKetidakpatuhans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'aktivitiSemakanId' => ['required'],
            'namaKriteriaKetidakpatuhan' => ['required', 'string', 'max:255'],
        ]);

        $existingKriteriaKetidakpatuhan = KriteriaKetidakpatuhan::where('namaKriteriaKetidakpatuhan', strtoupper($request->namaKriteriaKetidakpatuhan))->first();

        if($existingKriteriaKetidakpatuhan) {
            return response()->json(['error' => 'Tidak dapat merekodkan kriteria ketidakpatuhan ini. ' . strtoupper($request->namaKriteriaKetidakpatuhan) . ' telah wujud.'], 400);
        } else {
            $kriteriaKetidakpatuhan = strtoupper($validateData['namaKriteriaKetidakpatuhan']);

            $kriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
                'skopSemakanId' => $request->skopSemakanId,
                'skopKriteriaId' => $request->skopKriteriaId,
                'aktivitiSemakanId' => $request->aktivitiSemakanId,
                'namaKriteriaKetidakpatuhan' => strtoupper($request->namaKriteriaKetidakpatuhan),
            ]);
        }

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
