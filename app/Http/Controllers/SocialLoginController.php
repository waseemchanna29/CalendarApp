<?php

namespace App\Http\Controllers;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class SocialLoginController extends Controller
{
    public function  redirect($provider){
        return Socialite::driver($provider)
        ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/calendar.events'
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent' // Force to get refresh token
            ])
        ->redirect();

    }

    public function callback($provider){
        try {
  $googleUser = Socialite::driver('google')->user();

            // Check if refresh token is present
            if (!$googleUser->refreshToken) {
                Log::warning('No refresh token received for user: ' . $googleUser->getEmail());
            }

            // Find or create user
            $user = User::where('google_id', $googleUser->getId())->first();

            if ($user) {
                // Update existing user
                $user->update([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_access_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken ?? $user->google_refresh_token,
                    'google_token_expires_at' => now()->addSeconds($googleUser->expiresIn),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => bcrypt('password'),
                    'google_id' => $googleUser->getId(),
                    'google_access_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'google_token_expires_at' => now()->addSeconds($googleUser->expiresIn),
                    'avatar' => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                ]);
            }

            // Log the user in
            Auth::login($user, true);
               return redirect()->route('dashboard')->with('success', 'Successfully logged in with Google!');
    
    } catch (Exception $e) {
            Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Failed to login with Google. Please try again.');
        }
    }
}
