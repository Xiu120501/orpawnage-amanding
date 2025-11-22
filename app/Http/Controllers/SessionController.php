<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        // Generate CAPTCHA if attempts >= 3 and no captcha exists
        if (Session::get('login_attempts', 0) >= 3 && !Session::has('captcha_code')) {
            $this->generateCaptcha();
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $failedAttempts = Session::get('login_attempts', 0);

        // Validate CAPTCHA if attempts >= 3
        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required']
        ];

        if ($failedAttempts >= 3) {
            $rules['captcha'] = ['required'];

            // Validate captcha answer (case-sensitive)
            $captchaCode = Session::get('captcha_code');
            if ($request->captcha !== $captchaCode) {
                // Generate new CAPTCHA for security
                $this->generateCaptcha();
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['captcha' => 'Incorrect CAPTCHA code. Please try again.']);
            }
        }

        $credentials = $request->validate($rules);

        $credentials['email'] = strtolower($credentials['email']);
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            $this->incrementLoginAttempts();
            throw ValidationException::withMessages([
                'email' => 'No account found with this email'
            ]);
        }

        // Check if user registered via Google
        if ($user->password === null || $user->password === '') {
            $this->incrementLoginAttempts();
            throw ValidationException::withMessages([
                'email' => 'This account was created via Google. Please sign in with Google.'
            ]);
        }

        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $this->incrementLoginAttempts();
            throw ValidationException::withMessages([
                'password' => 'Incorrect password'
            ]);
        }

        // Clear login attempts on successful login
        Session::forget('login_attempts');
        Session::forget('captcha_code');

        $request->session()->regenerate();

        if (!$user->hasVerifiedEmail() && !$user->isAdmin) {
            return redirect()->route('verification.notice');
        }

        return $user->isAdmin ? redirect('/admin') : redirect('/');
    }

    /**
     * Increment login attempts and generate new CAPTCHA if needed
     */
    private function incrementLoginAttempts()
    {
        $attempts = Session::get('login_attempts', 0) + 1;
        Session::put('login_attempts', $attempts);

        // Generate new CAPTCHA for next attempt
        if ($attempts >= 3) {
            $this->generateCaptcha();
        }
    }

    /**
     * Generate mixed CAPTCHA code with uppercase, lowercase, and numbers
     */
    private function generateCaptcha()
    {
        $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowercase = 'abcdefghjkmnpqrstuvwxyz';
        $numbers = '23456789';

        $code = '';

        // Ensure at least one of each type
        $code .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $code .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $code .= $numbers[rand(0, strlen($numbers) - 1)];

        // Fill remaining 3 characters randomly from all
        $allChars = $uppercase . $lowercase . $numbers;
        for ($i = 0; $i < 3; $i++) {
            $code .= $allChars[rand(0, strlen($allChars) - 1)];
        }

        // Shuffle the code
        $code = str_shuffle($code);

        Session::put('captcha_code', $code);
    }

    /**
     * Refresh CAPTCHA via AJAX
     */
    public function refreshCaptcha()
    {
        $this->generateCaptcha();
        return response()->json([
            'success' => true
        ]);
    }

    /**
     * Generate CAPTCHA image
     */
    public function captchaImage()
    {
        $code = Session::get('captcha_code');

        if (!$code) {
            $this->generateCaptcha();
            $code = Session::get('captcha_code');
        }

        // Create image
        $width = 180;
        $height = 50;
        $image = imagecreatetruecolor($width, $height);

        // Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255);
        $textColors = [
            imagecolorallocate($image, 59, 130, 246),   // Blue
            imagecolorallocate($image, 249, 115, 22),   // Orange
            imagecolorallocate($image, 34, 197, 94),    // Green
            imagecolorallocate($image, 168, 85, 247),   // Purple
        ];
        $noiseColor = imagecolorallocate($image, 200, 200, 200);
        $lineColor = imagecolorallocate($image, 180, 180, 180);

        // Fill background
        imagefill($image, 0, 0, $bgColor);

        // Add noise dots
        for ($i = 0; $i < 100; $i++) {
            imagesetpixel($image, rand(0, $width), rand(0, $height), $noiseColor);
        }

        // Add wavy lines
        for ($i = 0; $i < 3; $i++) {
            $y = rand(10, $height - 10);
            for ($x = 0; $x < $width; $x++) {
                $yOffset = sin($x / 15) * 5;
                imagesetpixel($image, $x, $y + $yOffset, $lineColor);
            }
        }

        // Draw each character with slight rotation/offset
        $fontSize = 5; // Built-in font size (1-5)
        $charWidth = imagefontwidth($fontSize);
        $charHeight = imagefontheight($fontSize);
        $startX = ($width - (strlen($code) * ($charWidth + 8))) / 2;

        for ($i = 0; $i < strlen($code); $i++) {
            $char = $code[$i];
            $x = $startX + ($i * ($charWidth + 8)) + rand(-2, 2);
            $y = ($height - $charHeight) / 2 + rand(-5, 5);
            $color = $textColors[array_rand($textColors)];
            imagestring($image, $fontSize, $x, $y, $char, $color);
        }

        // Output image
        header('Content-Type: image/png');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');

        imagepng($image);
        imagedestroy($image);
        exit;
    }

    public function destroy()
    {
        Auth::logout();
        return redirect('/');
    }
}
