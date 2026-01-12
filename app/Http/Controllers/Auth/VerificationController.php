<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    // Show the "Enter Code" Page
    public function show()
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }
        return view('auth.verify-otp');
    }

    // Process the Code
    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $user = Auth::user();

        if ($user->verification_code === $request->code && now()->lessThan($user->verification_code_expires_at)) {

            // Success!
            $user->markEmailAsVerified();

            // Clear code
            $user->forceFill([
                'verification_code' => null,
                'verification_code_expires_at' => null
            ])->save();

            return redirect()->route('dashboard')->with('success', 'Email Verified!');
        }

        return back()->withErrors(['code' => 'Invalid or expired code.']);
    }

    // Resend Code
    public function resend()
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        // Generate New Code
        $code = rand(100000, 999999);
        $user->forceFill([
            'verification_code' => $code,
            'verification_code_expires_at' => now()->addMinutes(10)
        ])->save();

        // Send Email (We will use raw mail for simplicity, ideally use Mailable)
        Mail::raw("Your verification code is: $code", function ($message) use ($user) {
            $message->to($user->email)->subject('Verify your email');
        });

        return back()->with('success', 'New code sent!');
    }
}
