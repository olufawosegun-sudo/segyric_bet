<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account']) // Always show account picker
            ->redirect();
    }

    /**
     * Handle the callback from Google after authentication.
     */
    public function callback(Request $request)
    {
        try {
            // Check for error in callback (user denied access, etc.)
            if ($request->has('error')) {
                return redirect()->route('login')
                    ->withErrors(['error' => 'Google authentication was cancelled.']);
            }

            $googleUser = Socialite::driver('google')->user();

            // Validate essential data
            if (empty($googleUser->getEmail())) {
                return redirect()->route('login')
                    ->withErrors(['error' => 'Unable to retrieve your email from Google. Please try again.']);
            }

            DB::beginTransaction();

            // Check if user exists by google_id first, then by email
            $user = User::where('google_id', $googleUser->getId())->first();

            if (!$user) {
                // Check if a user with this email already exists (registered via email/password)
                $user = User::where('email', $googleUser->getEmail())->first();

                if ($user) {
                    // Link Google account to existing user
                    $user->google_id = $googleUser->getId();
                    $user->avatar = $googleUser->getAvatar();
                    $user->profile_image = $googleUser->getAvatar();
                    $user->save();
                } else {
                    // Create brand new user
                    $user = new User();
                    $user->username = $this->generateUsername($googleUser->getName());
                    $user->full_name = $googleUser->getName();
                    $user->email = $googleUser->getEmail();
                    $user->google_id = $googleUser->getId();
                    $user->avatar = $googleUser->getAvatar();
                    $user->profile_image = $googleUser->getAvatar();
                    $user->phone = null;
                    $user->country = 'Nigeria'; // Default, user can update in settings
                    $user->currency = 'NGN';
                    $user->password = null; // No password for social login
                    $user->role = 'user';
                    $user->status = 'active';
                    $user->wallet_balance = 0.00;
                    $user->email_verified_at = now(); // Google emails are verified
                    $user->save();

                    // Create wallet for new user
                    DB::table('wallets')->insert([
                        'user_id' => $user->id,
                        'balance' => 0.00,
                        'bonus_balance' => 0.00,
                        'currency' => 'NGN',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                // Update avatar on each login (it can change)
                $user->avatar = $googleUser->getAvatar();
                $user->profile_image = $googleUser->getAvatar();
                $user->last_login = now();
                $user->save();
            }

            DB::commit();

            // Log the user in
            Auth::login($user, true); // remember = true

            // Regenerate session for security
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));

        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            Log::warning('Google OAuth: Invalid state exception', ['error' => $e->getMessage()]);
            return redirect()->route('login')
                ->withErrors(['error' => 'Authentication session expired. Please try again.']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Google OAuth Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('login')
                ->withErrors(['error' => 'Something went wrong with Google sign-in. Please try again.']);
        }
    }

    /**
     * Generate a unique username from the user's Google name.
     */
    private function generateUsername(string $name): string
    {
        // Create base username from name (lowercase, no spaces)
        $base = Str::slug($name, '');

        // If empty, generate random
        if (empty($base)) {
            $base = 'user';
        }

        // Truncate to 15 chars max
        $base = Str::limit($base, 15, '');

        // Check uniqueness and append random numbers if needed
        $username = $base;
        $attempt = 0;

        while (User::where('username', $username)->exists()) {
            $attempt++;
            $username = $base . rand(100, 9999);
            if ($attempt > 10) {
                $username = $base . Str::random(6);
                break;
            }
        }

        return $username;
    }
}
