<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestEmail;

class EmailController extends Controller
{
    public function sendTestEmail(Request $request)
    {
        try {
            // Send the email
            Mail::to('test@mail.com')->send(new TestEmail());

            return response()->json([
                'status' => 'success',
                'message' => 'Test email sent successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send test email: ' . $e->getMessage()
            ], 500);
        }
    }
}
