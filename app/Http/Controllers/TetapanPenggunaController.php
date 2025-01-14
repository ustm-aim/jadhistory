<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\SuperUser;

class TetapanPenggunaController extends Controller
{
    /**
     * Permohonan akses.
     * Display list of access request
     */
    public function indexPermohonanAkses()
    {
        $permohonanAksess = User::where('statusAuditor', 'TANGGUH')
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
            $user->perananId = 1;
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
        $user = User::find($userId);

        // Check current user role
        $currentRole = $user->perananId;

        if ($currentRole === $request->perananId) {
            $roleName = $user->peranan->namaPeranan;

            return response()->json([
                'error' => 'Tidak dapat mengemaskini pengguna ini. Mereka merupakan ' . $roleName
            ], 400);
        } else {
            if ($request->perananId === 1) {
                // Update user's perananId
                $user->perananId = $request->perananId;
                $user->save();

                // Delete current user from super user
                SuperUser::where('userId', $userId)->delete();
            }

            if ($request->perananId === 2) {
                // Update user's perananId
                $user->perananId = $request->perananId;
                $user->save();

                // Create new super user
                SuperUser::create([
                    'userId' => $userId
                ]);
            }

            return response()->json([
                'user' => $user,
                'success' => 'Tahap pengguna ' . $user->idAuditor . ' berjaya dikemaskini.'
            ], 200);
        }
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
            // Update user status to 'SEKAT'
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

    /**
     * Senarai pengguna.
     * Destroy access to user account.
     */
    public function destroyAccess(string $userId) 
    {
        $user = User::find($userId);

        if($user) {
            // Check current user role
            $currentRole = $user->perananId;
            
            if ($currentRole === 2) {
                // Delete current user from super user
                SuperUser::where('userId', $userId)->delete();
            }

            $user = User::destroy(($userId));

            return response()->json([
                'data' => $user,
                'success' => 'Pengguna berjaya dipadam.', 
            ], 200);
        }
        else {
            return response()->json([
                'error' => 'Pengguna tidak ditemui.'
            ], 400);
        }
    }
}
