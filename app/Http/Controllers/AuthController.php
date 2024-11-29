<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PasswordResetToken;
use App\Mail\ResetPasswordMail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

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

            if ($user->passwordResetStatusAuditor === 'SEKAT') {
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

    /**
     * Step 1: Request Password Reset (Send Verification Code)
     */
    public function forgotPassword(Request $request) {
        $request->validate([
            'emelAuditor' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
        ]);
        
        $user = User::where('emelAuditor', $request->emelAuditor)
            ->first();
        
        if (!$user) {
            return response()->json([
                'error' => 'Emel tidak ditemui'
            ], 404);
        }
        
        // Generate the 6-digit numeric verification code
        $verificationCode = rand(100000, 999999);
        
        // Generate a random reset token
        $resetToken = Str::random(64); // This will be used for the email link
    
        // Store the verification code and expiration time in the password_reset_tokens table
        PasswordResetToken::updateOrCreate(
            ['emelAuditor' => $user->emelAuditor], // Use emelAuditor as the unique identifier
            [
                'verificationCode' => $verificationCode,
                'tokenExpiry' => Carbon::now()->addMinutes(30),
                'resetToken' => $resetToken, // Store the generated reset token
                'updated_at' => Carbon::now(),
            ]
        );        
        
        // Send the verification code to the user via email
        Mail::to($user->emelAuditor)->send(new ResetPasswordMail($resetToken, $user->emelAuditor, $verificationCode));
        
        return response()->json([
            'message' => 'Kod pengesahan telah dihantar ke emel anda'
        ], 200);
    }
    

    /**
     * Step 2: Verify the Code
     * This step checks if the email and verification code are valid.
     */
    public function verifyResetCode(Request $request) {
        // Validate the incoming request
        $request->validate([
            'emelAuditor' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'verificationCode' => 'required|string',
        ]);
    
        // Find the user reset information
        $userResetInfo = PasswordResetToken::where('emelAuditor', $request->emelAuditor)
            ->where('verificationCode', $request->verificationCode) 
            ->first();
    
        // Check if token is found and if it has not expired
        if (!$userResetInfo || $userResetInfo->tokenExpiry < Carbon::now()) {
            return response()->json([
                'error' => 'Kod pengesahan tidak sah atau telah tamat tempoh'
            ], 400);
        }
    
        return response()->json([
            'message' => 'Kod pengesahan sah'
        ], 200);
    }

    /**
     * Step 3: Reset Password
     */
    public function forgotPasswordReset(Request $request) {
        $request->validate([
            'kataLaluanAuditorBaharu' => ['required'] + $this->passwordRules(),
        ]);

        // Update new password
        $user->kataLaluanAuditor = Hash::make($request->kataLaluanAuditorBaharu);
        $user->save();

        return response()->json(['success' => 'Kata laluan berjaya diset.'], 200);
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
