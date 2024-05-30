<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisAudit;

class JenisAuditController extends Controller
{
    public function search(Request $request) {
        // Get search input request
        $searchJenisAuditInput = $request->jenisAuditInput;

        if($searchJenisAuditInput) {
            // Get jenisAuditInput based on searchJenisAuditInput
            $jenisAudits = JenisAudit::where('namaJenisAudit', 'LIKE', '%' . $searchJenisAuditInput . '%')
                ->paginate(10);

            return response()->json(['data' => $jenisAudits]);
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
        $jenisAudits = JenisAudit::paginate(10);

        return response()->json($jenisAudits);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'namaJenisAudit' => ['required', 'string', 'max:255'],
        ]);

        $existingJenisAudit = JenisAudit::where('namaJenisAudit', strtoupper($request->namaJenisAudit))->first();

        if($existingJenisAudit) {
            return response()->json(['error' => 'Tidak dapat merekodkan jenis audit ini. ' . strtoupper($request->namaJenisAudit) . ' telah wujud.'], 400);
        } else {
            $jenisAudit = strtoupper($validateData['namaJenisAudit']);

            $jenisAudit = JenisAudit::create([
                'namaJenisAudit' => $jenisAudit,
            ]);
        }

        return response()->json(['success' => 'Jenis Audit Berjaya Ditambah', 'data' => $jenisAudit], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $jenisAuditId)
    {
        $jenisAudit = JenisAudit::find($jenisAuditId);

        if($jenisAudit) {
            // Check changes in request
            $request->validate([
                'namaJenisAudit' => ['sometimes','required', 'string', 'max:255'],
            ]);

            $requestData = [
                'namaJenisAudit' => strtoupper($request->namaJenisAudit),
            ];

            $currentData = [
                'namaJenisAudit' => $jenisAudit->namaJenisAudit,
            ];

            if (empty(array_diff_assoc($requestData, $currentData))) {
                return response()->json(['error' => 'Tiada medan untuk dikemas kini.'], 400);
            }

            // Check if the updated data matches any other row
            $existingJenisAudit = JenisAudit::where('id', '!=', $jenisAuditId)
            ->where('namaJenisAudit', $request->namaJenisAudit)
            ->first();

            if ($existingJenisAudit) {
                return response()->json(['error' => 'Tidak dapat merekodkan jenis audit ini. Jenis Audit ' . strtoupper($request->namaJenisAudit) . ' telah wujud.'], 400);
            }

            // Apply changes and save
            $jenisAudit->fill($requestData);
            $jenisAudit->save();

            return response()->json(['success' => 'Jenis audit berjaya dikemas kini.', 'data' => $jenisAudit], 200);
            } else {
                return response()->json(['error' => 'Jenis Audit tidak ditemui.'], 400);
            }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $jenisAuditId)
    {
        $jenisAudit = JenisAudit::find($jenisAuditId);

        if($jenisAudit) {
            return response()->json(['success' => 'Maklumat jenis audit berjaya dipadam', 'data' => JenisAudit::destroy(($jenisAuditId))], 200);
        }
        else {
            return response()->json(['error' => 'Maklumat jenis audit tidak ditemui'], 404);
        }
    }

    /**
     * Display jenis audit data to the front end.
    */
    public function getJenisAudit()
    {
        $jenisAudits = JenisAudit::all();

        return response()->json($jenisAudits);
    }
}
