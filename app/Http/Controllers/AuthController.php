<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login existing user.
     */
    public function login(Request $request) {
        $credentials = $request->validate([
            'idAuditor' => ['required', 'string', 'max:255'],
            'kataLaluanAuditor' => ['required'],
        ]);

        $user = User::with('peranan')
            ->where('idAuditor', $credentials['idAuditor'])
            ->first();

        if ($user && Hash::check($credentials['kataLaluanAuditor'], $user->kataLaluanAuditor)) {
            $role = $user->peranan->id;

            if ($role === 3) {
                return response()->json([
                    'error' => 'Log masuk gagal. Sila tunggu permohonan akses diberi oleh admin'
                ], 403);
            }

            if ($user->statusAuditor === 'SEKAT') {
                return response()->json([
                    'error' => 'Akses ditolak'
                ], 403);
            }

            $token = $user->createToken('StaffAIMToken:' . $credentials['idAuditor']);

            return response()->json([
                'user' => $user,
                'role' => $role,
                'token' => $token->plainTextToken,
                'message' => 'Berjaya log masuk'
            ], 200);
        } else {
            return response()->json([
                'error' => 'Tiada maklumat kakitangan ditemui atau kata laluan tidak sah'
            ], 401);
        }
    }

    /**
     * Register new user.
     */
    public function register(Request $request) {
        $request->validate([
            'idAuditor' => ['required', 'string', 'max:255'],
            'namaAuditor' => ['required', 'string', 'max:255'],
            'emelAuditor' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'kataLaluanAuditor' => $this->passwordRules(),
        ]);

        // Convert idAuditor and namaAuditor to uppercase
        $idAuditor = strtoupper($request->idAuditor);
        $namaAuditor = strtoupper($request->namaAuditor);

        $user = User::create([
            'idAuditor' => $idAuditor,
            'namaAuditor' => $namaAuditor,
            'emelAuditor' => $request->emelAuditor,
            'kataLaluanAuditor' => Hash::make($request->kataLaluanAuditor),
            'statusAuditor' => 'Tangguh',
            'perananId' => '3',
        ]);

        $role = $user->peranan->id;

        return response()->json([
            'user' => $user,
            'role' => $role,
            'message' => 'Permohonan akaun diterima'
        ], 200);
    }

    protected function passwordRules() {
        return [
            'required',
            'string',
            'min:8',         // Minimum length of 8 characters
            'regex:/[a-z]/', // Must contain at least one lowercase letter
            'regex:/[A-Z]/', // Must contain at least one uppercase letter
            'regex:/[0-9]/', // Must contain at least one digit
            'regex:/[@$!%*?&#\.]/', // Must contain at least one special character
            'confirmed',
        ];
    }

    /**
     * Logout current user.
     */
    public function logout(Request $request) {
        $request->user()->tokens()->delete();

        return response()->json(['success' => 'Berjaya dilog keluar'], 200);
    }
}
