<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TetapanProfilController extends Controller
{
    /**
     * Set new password by current authenticated user.
     */
    public function resetPassword(Request $request) {
        // Get current authenticated user
        $user = Auth::user();
    
        // Check if $user is an instance of the User model
        if (!$user instanceof User) {
            return response()->json(['error' => 'Pengguna tidak ditemui.'], 404);
        }

        // Validate the request
        $request->validate([
            'kataLaluanAuditor' => ['required', 'string', 'max:255'],
            'kataLaluanAuditorBaharu' => ['required'] + $this->passwordRules(),
        ]);

        // Match old password
        if (Hash::check($request->kataLaluanAuditor, $user->kataLaluanAuditor)) {
            // Check if new password is the same as the old one
            if ($request->kataLaluanAuditor === $request->kataLaluanAuditorBaharu) {
                return response()->json([
                    'error' => 'Kata laluan baharu tidak boleh sama dengan kata laluan terkini.'
                ], 400);
            }

            // Update new password
            $user->kataLaluanAuditor = Hash::make($request->kataLaluanAuditorBaharu);
            $user->save();

            return response()->json(['success' => 'Kata laluan berjaya diset.'], 200);
        } else {
            return response()->json(['error' => 'Kata laluan terkini tidak sah.'], 422);
        }
    }

    protected function passwordRules() {
        return [
            'required',
            'string',
            'min:8',         // Minimum length of 8 characters
            'regex:/[a-z]/', // Must contain at least one lowercase letter
            'regex:/[A-Z]/', // Must contain at least one uppercase letter
            'regex:/[0-9]/', // Must contain at least one digit
            'confirmed',
        ];
    }
}
