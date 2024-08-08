<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    public function search(Request $request) {
        // Validate the request data
        $searchJabatanInput = $request->validate([
            'bahagianId' => ['required'],
            'namaJabatan' => ['required', 'string', 'max:255'],
        ]);

        if($searchJabatanInput) {
            // Get jabatan based on searchJabatanInput
            $jabatans = Jabatan::where('bahagianId', $request->bahagianId)
                ->where('namaJabatan', 'LIKE', '%' . $request->namaJabatan . '%')
                ->paginate(10);

            return response()->json(['data' => $jabatans]);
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
        $jabatans = Jabatan::with('bahagian')->get();

        return response()->json($jabatans);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'bahagianId' => ['required'],
            'namaJabatan' => ['required', 'string', 'max:255'],
        ]);

        $existingJabatan = Jabatan::where('bahagianId', $request->bahagianId)
        ->where('namaJabatan', strtoupper($request->namaJabatan))
        ->exists();

        if($existingJabatan) {
            return response()->json(['error' => 'Tidak dapat merekodkan jabatan ini. ' . strtoupper($request->namaJabatan) . ' telah wujud.'], 400);
        } else {
            $jabatan = strtoupper($validateData['namaJabatan']);

            $jabatan = Jabatan::create([
                'bahagianId' => $request->bahagianId,
                'namaJabatan' => strtoupper($request->namaJabatan),
            ]);
        }

        return response()->json(['success' => 'Jabatan Berjaya Ditambah', 'data' => $jabatan], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $jabatanId)
    {
        $jabatan = Jabatan::find($jabatanId);

        if($jabatan) {
            // Check changes in request
            $requestData = $request->only(['bahagianId', 'namaJabatan']);
            $currentData = [
                'bahagianId' => $jabatan->bahagianId,
                'namaJabatan' => $jabatan->namaJabatan,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }
            else {
                $request->validate([
                    'bahagianId' => ['sometimes','required', 'exists:bahagians,id'],
                    'namaJabatan' => ['sometimes','required', 'string', 'max:255'],
                ]);

                // Check if the updated data matches any other row
                $existingJabatan = Jabatan::where('bahagianId', $request->bahagianId)
                ->where('namaJabatan', strtoupper($request->namaJabatan))
                ->where('id', '!=', $jabatan->id)
                ->first();

                if($existingJabatan) {
                    return response()->json(['error' => 'Tidak dapat merekodkan jabatan ini. Jabatan ' . strtoupper($request->namaJabatan) . ' telah wujud.'], 400);
                }
                else {

                    // Apply changes and save
                    $jabatan->fill([
                        'bahagianId' => $request -> bahagianId,
                        'namaJabatan' => strtoupper($request->namaJabatan)]);
                    $jabatan->save();

                    return response()->json(['success' => 'Jabatan berjaya dikemas kini.', 'data' => $jabatan], 200);
                }
            }
        }
        else {
            return response()->json(['error' => 'Jabatan tidak ditemui.'], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $jabatanId)
    {
        $jabatan = Jabatan::find($jabatanId);

        if($jabatan) {
            return response()->json(['success' => 'Maklumat jabatan berjaya dipadam', 'data' => Jabatan::destroy(($jabatanId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat jabatan tidak ditemui'], 404);
        }
    }

    /**
     * Display bahagian data to the front end.
    */
    public function getJabatan()
    {
        $jabatans = Jabatan::all();

        return response()->json($jabatans);
    }
}
