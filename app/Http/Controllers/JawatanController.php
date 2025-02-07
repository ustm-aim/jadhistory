<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jawatan;

class JawatanController extends Controller
{
    public function search(Request $request)
    {
        $searchJawatanInput = $request->jawatanInput;

        if($searchJawatanInput) {
            $jawatans = Jawatan::where('namaJawatan', 'LIKE', '%' . $searchJawatanInput . '%')
                ->paginate(10);

            return response()->json(['data' => $jawatans]);
        } else {
            return response()->json(['error' => 'Tiada medan data'], 400);
        }
    }

    public function index()
    {
        $jawatans = Jawatan::all();

        return response()->json($jawatans);
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'namaJawatan' => ['required', 'string', 'max:255'],
        ]);

        $exisitingJawatan = Jawatan::where('namaJawatan', strtoupper($request->namaJawatan))->first();

        if($exisitingJawatan) {
            return response()->json(['error' => 'Tidak dapat merekodkan jawatan ini. ' . strtoupper($request->namaJawatan) . ' telah wujud.'], 400);
        } else {
            $jawatan = strtoupper($validateData['namaJawatan']);

            $jawatan = Jawatan::create([
                'namaJawatan' => $jawatan,
            ]);
        }

        return response()->json(['success' => 'Jawatan berjaya ditambah', 'data' => $jawatan], 200);

    }

    public function update(Request $request, string $jawatan)
    {
        $jawatan = Jawatan::find($jawatan);

        if($jawatan) {
            $request->validate([
                'namaJawatan' => ['sometimes', 'required', 'string', 'max:255'],
            ]);

            $requestData = [
                'namaJawatan' => strtoupper($request->namaJawatan),
            ];

            $currentData = [
                'namaJawatan' => $jawatan->namaJawatan,
            ];

            if(empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            $existingJawatan = Jawatan::where('id', '!=', $jawatan)
            ->where('namaJawatan', $request->namaJawatan)
            ->first();

            if($existingJawatan) {
                return response()->json(['error' => 'Tidak dapat merekodkan jawatan ini. Jawatan ' . strtoupper($request->namaJawatan) . ' telah wujud.'], 400);
            }

            $jawatan->fill($requestData);
            $jawatan->save();

            return response()->json(['success' => 'Jawatan berjaya dikemas kini.', 'data' => $jawatan], 200);
        } else {
            return response()->json(['error' => 'Jawatan tidak ditemui'], 400);
        }
    }

    public function destroy(string $jawatanId)
    {
        $jawatan = Jawatan::find($jawatanId);

        if($jawatan) {
            return response()->json(['success' => 'Maklumat jawatan berjaya dipadam', 'data' => Jawatan::destroy(($jawatanId))], 200);
        } else {
            return response()->json(['error' => 'Maklumat jawatan tidak ditemui'], 404);
        }
    }

    public function getJawatan()
    {
        $jawatans = Jawatan::all();

        return response()->json($jawatans);
    }
}
