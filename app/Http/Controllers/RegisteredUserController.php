<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // Validate input
        $userAttributes = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9_]+$/', // Only alphanumeric and underscore
                function ($attribute, $value, $fail) {
                    $username = strtolower($value);

                    // Check if username contains "salt" (case-insensitive)
                    if (stripos($username, 'salt') !== false) {
                        $fail('Usernames containing "salt" are not allowed.');
                        return;
                    }

                    // Check if username looks like an archived username
                    if (preg_match('/_deleted_\d+$/', $username)) {
                        $fail('This username format is not allowed.');
                        return;
                    }

                    // Check if username exists in active users
                    if (User::where('username', $username)->exists()) {
                        $fail('The username has already been taken.');
                        return;
                    }

                    // Check if username was previously used (check archived pattern in soft-deleted records)
                    // Pattern: username_deleted_timestamp
                    $archivedUsername = User::onlyTrashed()
                        ->where('username', 'LIKE', $username . '_deleted_%')
                        ->exists();

                    if ($archivedUsername) {
                        $fail('This username is no longer available.');
                        return;
                    }
                },
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    $email = strtolower($value);

                    // Block emails with plus addressing (+) completely
                    if (strpos($email, '+') !== false) {
                        $fail('Email addresses with plus signs (+) are not allowed.');
                        return;
                    }

                    // Check if email already exists (only active users, allow reuse after deletion)
                    if (User::where('email', $email)->exists()) {
                        $fail('An account with this email address already exists.');
                        return;
                    }
                },
            ],
            'contact_number' => [
                'required',
                'string',
                'regex:/^09\d{9}$/',
                'size:11'
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(6)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        // Convert to lowercase for consistency
        $username = strtolower($userAttributes['username']);
        $email = strtolower($userAttributes['email']);

        // Create the user
        $user = User::create([
            'username' => $username,
            'email' => $email,
            'contact_number' => $userAttributes['contact_number'],
            'password' => $userAttributes['password'], // Will be hashed automatically
        ]);

        // Send verification email
        $user->sendEmailVerificationNotification();

        return redirect('/register')->with('success', 'Successfully registered! Please check your email for a verification link.');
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
