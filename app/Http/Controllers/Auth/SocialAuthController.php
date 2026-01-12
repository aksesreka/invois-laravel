<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    // 1. Redirect to Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2. Handle Callback
    public function callback()
    {
        try { // <--- I UNCOMMENTED THIS LINE SO IT WORKS

            // Added stateless() to fix the InvalidStateException error
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Find user by Google ID OR Email
            $user = User::where('google_id', $googleUser->id)
                        ->orWhere('email', $googleUser->email)
                        ->first();

            if ($user) {
                // Update Google ID if not set (merging accounts)
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->id]);
                }

                // Google users are auto-verified
                if (!$user->email_verified_at) {
                    $user->update(['email_verified_at' => now()]);
                }

                Auth::login($user);
            } else {
                // Create New User
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'password' => null, // No password
                    'email_verified_at' => now(), // Auto verify
                ]);
                Auth::login($user);
            }

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            // Log the error if you need to debug later: \Log::error($e->getMessage());
            return redirect()->route('login')->with('error', 'Google Login Failed');
        }
    }
}
