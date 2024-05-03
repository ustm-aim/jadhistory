<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TetapanPenggunaController extends Controller
{
    /**
     * Permohonan akses.
     * Display list of access request
     */
    public function indexPermohonanAkses()
    {
        $permohonanAksess = User::where('statusAuditor', 'Tangguh')
            ->get();

        return response()->json($permohonanAksess, 200);
    }

    /**
     * Permohonan akses.
     * Give access to user register application.
     */
    public function giveAccess(string $userId)
    {
        // Find user
        $user = User::find($userId);

        if ($user) {
            // Update user status to 'BENAR'
            $user->statusAuditor = 'BENAR';
            $user->save();

            return response()->json([
                'user' => $user,
                'success' => 'Akses untuk pengguna ' . $user->idAuditor . ' berjaya dibenarkan.'
            ], 200);
        } else {
            return response()->json(['error' => 'Pengguna tidak ditemui.'], 400);
        }
    }

    /**
     * Permohonan akses.
     * Reject access to user register application.
     */
    public function rejectAccess(string $userId)
    {
        // Find user
        $user = User::find($userId);

        if ($user) {
            return response()->json([
                'success' => 'Akses untuk pengguna ' . $user->idAuditor . ' berjaya ditolak.',
                'user' => User::destroy(($userId))
            ], 200);
        } else {
            return response()->json(['error' => 'Pengguna tidak ditemui.'], 400);
        }
    }

    /**
     * Senarai pengguna.
     * Display list of user list
     */
    public function indexSenaraiPengguna()
    {
        $senaraiPenggunas = User::with('peranan')
            ->whereIn('statusAuditor', ['BENAR', 'SEKAT'])
            ->get();

        return response()->json($senaraiPenggunas, 200);
    }

    /**
     * Senarai pengguna.
     * Update user level.
     */
    public function updateUserLevel(Request $request, string $userId)
    {
    }

    /**
     * Senarai pengguna.
     * Allow access to user account.
     */
    public function allowAccess(string $userId)
    {
        // Find user
        $user = User::find($userId);

        if ($user) {
            // Update user status to 'BENAR'
            $user->statusAuditor = 'BENAR';
            $user->save();

            return response()->json([
                'user' => $user,
                'success' => 'Akses untuk pengguna ' . $user->idAuditor . ' berjaya dibenarkan.'
            ], 200);
        } else {
            return response()->json(['error' => 'Pengguna tidak ditemui.'], 400);
        }
    }

    /**
     * Senarai pengguna.
     * Block access to user account.
     */
    public function blockAccess(string $userId)
    {
        // Find user
        $user = User::find($userId);

        if ($user) {
            // Update user status to 'BENAR'
            $user->statusAuditor = 'SEKAT';
            $user->save();

            return response()->json([
                'user' => $user,
                'success' => 'Akses untuk pengguna ' . $user->idAuditor . ' berjaya disekat.'
            ], 200);
        } else {
            return response()->json(['error' => 'Pengguna tidak ditemui.'], 400);
        }
    }
}
