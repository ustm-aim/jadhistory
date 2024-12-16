<?php

namespace App\Http\Controllers;
use App\Models\AktivitiSemakan;
use Illuminate\Http\Request;

class AktivitiSemakanController extends Controller
{
    public function search (Request $request) {
        $searchAktivitiSemakanInput = $request->validate([
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'namaAktivitiSemakan'  => ['required', 'string', 'max:255'],
        ]);

        if ($searchAktivitiSemakanInput) {
            $aktivitiSemakans = AktivitiSemakan::where('skopSemakanId', $request->skopSemakanId)
            ->where('skopKriteriaId', $request->skopKriteriaId)
            ->where('namaAktivitiSemakan', 'LIKE', '%' . $request->namaAktivitiSemakan . '%')
            ->paginate(10);

            return response()->json(['data' => $aktivitiSemakans]);
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aktivitiSemakans = AktivitiSemakan::with('skopKriteria', 'skopKriteria.skopSemakan')->get();

        return response()->json($aktivitiSemakans);
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'skopKriteriaId' => ['required'],
            'namaAktivitiSemakan' => ['required', 'string', 'max:255'],
        ]);

        $existingAktivitiSemakan = AktivitiSemakan::where('skopKriteriaId', $request->skopKriteriaId)
        ->where('namaAktivitiSemakan', strtoupper($request->namaAktivitiSemakan))
        ->exists();

        if($existingAktivitiSemakan) {
            return response()->json(['error' => 'Tidak dapat merekodkan aktiviti semakan ini. ' . strtoupper($request->namaAktivitiSemakan) . ' telah wujud.'], 400);
        } else {
            $aktivitiSemakan = strtoupper($validateData['namaAktivitiSemakan']);

            $aktivitiSemakan = AktivitiSemakan::create([
                'skopKriteriaId' => $request->skopKriteriaId,
                'namaAktivitiSemakan' => strtoupper($request->namaAktivitiSemakan),
            ]);
        }

        return response()->json(['success' => 'Aktiviti semakan berjaya ditambah', 'data' => $aktivitiSemakan], 200);
    }

    public function update(Request $request, string $aktivitiSemakanId)
    {
        $aktivitiSemakan = AktivitiSemakan::find($aktivitiSemakanId);

        if($aktivitiSemakan) {
            // Check changes in request
            $requestData = $request->only(['skopKriteriaId','namaAktivitiSemakan']);
            $currentData = [
                'skopKriteriaId' => $aktivitiSemakan->skopKriteriaId,
                'namaAktivitiSemakan' => $aktivitiSemakan->namaAktivitiSemakan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                $request->validate([
                    'skopSemakanId' => ['sometimes','required', 'exists:skop_semakans,id'],
                    'namaAktivitiSemakan' => ['sometimes','required', 'string', 'max:255'],
                ]);

                // Check if the updated data matches any other row
                $existingAktivitiSemakan = AktivitiSemakan::where('skopKriteriaId', $request->skopKriteriaId)
                ->where('namaAktivitiSemakan', strtoupper($request->namaAktivitiSemakan))
                ->where('id', '!=', $aktivitiSemakan->id)
                ->first();

                if($existingAktivitiSemakan) {
                    return response()->json(['error' => 'Tidak dapat merekodkan aktiviti semakan ini. Aktiviti semakan ' . strtoupper($request->namaAktivitiSemakan) . ' telah wujud.'], 400);
                }

                // Apply changes and save
                $aktivitiSemakan->fill([
                    'skopKriteriaId' => $request->skopKriteriaId,
                    'namaAktivitiSemakan' => strtoupper($request->namaAktivitiSemakan),
                ]);
                $aktivitiSemakan->save();

                return response()->json(['success' => 'Aktiviti semakan berjaya dikemas kini.', 'data' => $aktivitiSemakan], 200);
            }
        }
        else {
            return response()->json(['error' => 'Aktiviti semakan tidak ditemui.'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $aktivitiSemakanId)
    {
        $aktivitiSemakan = AktivitiSemakan::find($aktivitiSemakanId);

        if($aktivitiSemakan) {
            return response()->json(['success' => 'Maklumat aktiviti semakan berjaya dipadam', 'data' => AktivitiSemakan::destroy(($aktivitiSemakanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat aktiviti semakan tidak ditemui'], 404);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function getAktivitiSemakan()
    {
        $aktivitiSemakans = AktivitiSemakan::all();

        return response()->json($aktivitiSemakans);
    }
}
