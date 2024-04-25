<?php

namespace App\Http\Controllers;
use App\Models\AktivitiSemakan;
use App\Models\SkopKriteria;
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
        $aktivitiSemakans = AktivitiSemakan::with('skopKriteria', 'skopKriteria.skopSemakan')->paginate(10);

        return response()->json($aktivitiSemakans);
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'skopSemakanId' => ['required'],
            'skopKriteriaId' => ['required'],
            'namaAktivitiSemakan' => ['required', 'string', 'max:255'],
        ]);

        $existingAktivitiSemakan = AktivitiSemakan::with('skopKriteria')
            ->where('skopKriteria.skopSemakanId', $request->skopSemakanId)
            ->where('skopKriteria.id', $request->skopKriteriaId)
            ->where('namaAktivitiSemakan', strtoupper($request->namaAktivitiSemakan))
            ->first();

        if($existingAktivitiSemakan) {
            return response()->json(['error' => 'Tidak dapat merekodkan aktiviti semakan ini. ' . strtoupper($request->namaAktivitiSemakan) . ' telah wujud.'], 400);
        } else {
            $aktivitiSemakan = strtoupper($validateData['namaAktivitiSemakan']);

            $aktivitiSemakan = AktivitiSemakan::create([
                'skopKriteriaId' => $request->skopKriteriaId,
                'namaAktivitiSemakan' => strtoupper($request->namaAktivitiSemakan),
            ]);

            return response()->json(['success' => 'Aktiviti Semakan Berjaya Ditambah', 'data' => $aktivitiSemakan], 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $aktivitiSemakanId)
    {
        $aktivitiSemakan = AktivitiSemakan::find($aktivitiSemakanId);

        if($aktivitiSemakan) {
            return response()->json(['success' => 'Maklumat unit berjaya dipadam', 'data' => AktivitiSemakan::destroy(($aktivitiSemakanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat unit tidak ditemui'], 404);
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
