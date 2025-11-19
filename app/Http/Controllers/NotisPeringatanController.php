<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Audit;
use App\Models\AuditPeringatan;

class NotisPeringatanController extends Controller
{
    /**
     * Store a newly created notis peringatan ketidakpatuhan.
     */
    public function storeNotisPeringatanKetidakpatuhan(Request $request, string $auditId)
    {
        $audit = Audit::find($auditId);

        if (!$audit) {
            return response()->json([
                'error' => 'Ketidakpatuhan kakitangan tidak dijumpai.'
            ], 404);
        }

        $request->validate([
            // Notis peringatan conditional group
            'notisPeringatan' => ['nullable', 'array'],
            'notisPeringatan.*.notisPeringatanFile' => [
                'required_with:notisPeringatan.*.tarikhSuratDikeluarkan,notisPeringatan.*.peringkat',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240'
            ],
            'notisPeringatan.*.tarikhSuratDikeluarkan' => [
                'required_with:notisPeringatan.*.notisPeringatanFile,notisPeringatan.*.peringkat',
                'date'
            ],
            'notisPeringatan.*.peringkat' => [
                'required_with:notisPeringatan.*.notisPeringatanFile,notisPeringatan.*.tarikhSuratDikeluarkan',
                'string',
                'max:255'
            ],
        ]);

        if ($request->has('notisPeringatan') && is_array($request->notisPeringatan) && count($request->notisPeringatan)) {
            foreach ($request->notisPeringatan as $item) {
                $file = $item['notisPeringatanFile'];

                // Stores in storage/app/public/notis-peringatan/ketidakpatuhan
                $storedPath = $file->store('notis-peringatan/ketidakpatuhan', 'public');

                AuditPeringatan::create([
                    'auditId' => $auditId,
                    'notisPeringatanFile' => $file->getClientOriginalName(),
                    'notisPeringatanPath' => $storedPath,
                    'mimeType' => $file->getClientMimeType(),
                    'tarikhSuratDikeluarkan' => $item['tarikhSuratDikeluarkan'],
                    'peringkat' => $item['peringkat'],
                ]);
            }
        }

        return response()->json([
            'success' => 'Ketidakpatuhan kakitangan berjaya ditambah',
            // 'auditPeringatan' => $auditPeringatan
        ], 200);
    }

    /**
     * Store a newly created notis peringatan ketidakpatuhan.
     */
    public function destroyNotisPeringatanKetidakpatuhan(Request $request, string $auditPeringatanId)
    {
        $auditPeringatan = AuditPeringatan::find($auditPeringatanId);

        if ($auditPeringatan) {
            // Delete audit (parent) & audit peringatan (child)
            $auditPeringatan->delete();
            
            return response()->json([
                'success' => 'Maklumat notis peringatan ketidakpatuhan berjaya dipadam',
            ], 200);
        }

        return response()->json([
            'error' => 'Maklumat ketidakpatuhan notis peringatan ketidakpatuhan tidak ditemui'
        ], 404);
    }
}
