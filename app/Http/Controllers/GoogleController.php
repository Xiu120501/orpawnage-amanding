<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Notifications\WelcomeNotification;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    /**
     * Redirect to Google for authentication.
     *
     * This includes 'prompt=select_account' to always show the account chooser,
     * preventing automatic sign-in with the last used Google account on mobile.
     */
    public function redirectToGoogle()
    {
        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');

        return $driver
            ->with(['prompt' => 'select_account']) // ✅ Force account picker
            ->redirect();
    }

    /**
     * Handle the callback from Google after authentication.
     */
    public function handleGoogleCallback()
    {
        try {
            // Fetch the authenticated Google user details
            $googleUser = Socialite::driver('google')->user();
            $googleEmail = strtolower($googleUser->getEmail());

            // Block emails with plus addressing (+) completely
            if (strpos($googleEmail, '+') !== false) {
                return redirect('/login')->with(
                    'error',
                    'Email addresses with plus signs (+) are not allowed for registration.'
                );
            }

            // Check if user exists with this exact email
            $user = User::where('email', $googleEmail)->first();

            // If user doesn't exist, create a new one
            if (!$user) {
                // Generate base username from Google profile
                $baseUsername = strtolower(
                    str_replace(' ', '', $googleUser->getName()) . '_' . substr($googleUser->getId(), 0, 4)
                );

                // If baseUsername contains "salt", use a different approach
                if (stripos($baseUsername, 'salt') !== false) {
                    $baseUsername = 'user_' . substr($googleUser->getId(), 0, 8);
                }

                // Ensure username is unique across ALL records (including soft-deleted)
                // This prevents reusing deleted usernames
                $username = $baseUsername;
                $counter = 1;

                while (User::withTrashed()->where('username', $username)->exists() || stripos($username, 'salt') !== false) {
                    $username = $baseUsername . $counter;
                    $counter++;
                }

                // Also check for archived usernames (pattern: username_deleted_timestamp)
                while (User::onlyTrashed()->where('username', 'LIKE', $username . '_deleted_%')->exists()) {
                    $username = $baseUsername . $counter;
                    $counter++;
                }

                Log::info("Creating new Google user with username: {$username}");

                $user = User::create([
                    'username' => $username,
                    'email' => $googleEmail,
                    'password' => bcrypt(rand(100000, 999999)), // Generate a random password
                    'email_verified_at' => now(),
                    'signed_up_with_google' => true,
                    'has_set_password' => false,
                ]);

                // Send a welcome notification to the new user
                $user->notify(new WelcomeNotification());
            } else {
                // User exists - verify their email if not already verified
                // Since Google has verified this email, we can trust it
                if (is_null($user->email_verified_at)) {
                    $user->email_verified_at = now();
                    $user->save();
                    Log::info("Email automatically verified for user {$user->id} via Google login");
                }
            }

            // Log the user into Laravel
            Auth::login($user);

            // Handle pending adoption confirmation redirect, if applicable
            if (session('pending_confirmation')) {
                $applicationId = session('pending_confirmation');
                session()->forget('pending_confirmation');

                return redirect()->route('adoption.confirm.direct', ['id' => $applicationId]);
            }

            // Redirect based on user role
            return redirect($user->isAdmin ? '/admin' : '/');
        } catch (\Exception $e) {
            // Log the FULL error details
            Log::error('Google Login Error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            Log::error('Google Email attempted: ' . ($googleEmail ?? 'unknown'));

            return redirect('/login')->with(
                'error',
                'Google login failed: ' . $e->getMessage() // Show actual error in development
            );
        }
    }

    /**
     * Logout user and clear session properly.
     */
    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/login')->with('status', 'You have been logged out.');
    }

    /**
     * Extract base email by removing plus addressing
     * Example: user+tag@domain.com -> user@domain.com
     */
    private function extractBaseEmail(string $email): string
    {
        // Split email into local part and domain
        list($localPart, $domain) = explode('@', $email, 2);

        // Remove everything after '+' in the local part
        $baseLocalPart = explode('+', $localPart)[0];

        // Reconstruct the base email
        return $baseLocalPart . '@' . $domain;
    }
}
