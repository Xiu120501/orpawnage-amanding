<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Notifications\AccountDeleted;
use App\Notifications\PasswordChanged;
use App\Notifications\EmailChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Traits\Auditable;

class SettingsController extends Controller
{
    use Auditable;

    // FOR USER SETTINGS
    public function show()
    {
        return view('settings');
    }

    public function updateEmail(Request $request)
    {
        $user = $request->user();

        // Check if user has set up a password first
        if (!$user->has_set_password || empty($user->password)) {
            return back()->withErrors([
                'settings_email' => 'You must set up a password before you can change your email address.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        $request->validate([
            'settings_email_current_password' => ['required', 'current_password'],
            'settings_email' => ['required', 'email']
        ]);

        $newEmail = strtolower($request->settings_email);
        $currentUserId = Auth::id();

        // Block emails with plus addressing (+) completely
        if (strpos($newEmail, '+') !== false) {
            return back()->withErrors([
                'settings_email' => 'Email addresses with plus signs (+) are not allowed.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        // Check if email already exists among active users (excluding current user)
        // Soft-deleted users are not checked - emails can be reused after deletion
        $existingUser = User::where('id', '!=', $currentUserId)
            ->where('email', $newEmail)
            ->exists();

        if ($existingUser) {
            return back()->withErrors([
                'settings_email' => 'An account with this email address already exists.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        $oldEmail = $user->email;
        $user->email = $newEmail;
        $user->email_verified_at = null;
        $user->save();

        // Send verification email for new address
        $user->sendEmailVerificationNotification();

        // Notify old email address about the change
        if (config('mail.old_email_notification')) {
            Notification::route('mail', $oldEmail)->notify(new EmailChanged($user));
        }

        return redirect()->back()
            ->with('settings-success', 'Email updated successfully! Please verify your new email address.')
            ->withFragment('settingsModal?tab=account-tab');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'settings_current_password' => ['required', 'current_password'],
            'settings_password' => [
                'required',
                'confirmed',
                Password::min(6)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->settings_password)
        ]);

        // Send password change notification
        $user->notify(new PasswordChanged());

        return redirect()->back()
            ->with('settings-success', 'Password updated successfully!')
            ->withFragment('settingsModal?tab=password-tab');
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'settings_delete_current_password' => ['required', 'current_password']
        ]);

        $user = $request->user();
        $userEmail = $user->email;
        $userId = $user->id;
        $originalUsername = $user->username;

        Log::info("Starting account deletion for user ID: {$userId}, email: {$userEmail}, username: {$originalUsername}");

        try {
            /**
             * ==============================
             * COUNT RELATED RECORDS
             * ==============================
             */
            $adoptionCount  = \App\Models\AdoptionApplication::where('user_id', $userId)->count();
            $surrenderCount = \App\Models\SurrenderApplication::where('user_id', $userId)->count();
            $abuseCount     = \App\Models\AnimalAbuseReport::where('user_id', $userId)->count();
            $missingCount   = \App\Models\MissingPetReport::where('user_id', $userId)->count();
            $bugReportCount = \App\Models\BugReport::where('user_id', $userId)->count();

            Log::info("User {$userId} has: {$adoptionCount} adoptions, {$surrenderCount} surrenders, {$abuseCount} abuse reports, {$missingCount} missing reports, {$bugReportCount} bug reports");

            /**
             * ==============================
             * AUTO-REJECT PENDING ADOPTION APPLICATIONS
             * ==============================
             * Reject applications with statuses: to be confirmed, confirmed, to be scheduled, adoption on-going
             */
            Log::info("Auto-rejecting pending adoption applications...");
            $pendingAdoptions = \App\Models\AdoptionApplication::where('user_id', $userId)
                ->whereIn('status', ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going'])
                ->get();

            foreach ($pendingAdoptions as $application) {
                $application->status = 'rejected';
                $application->reject_reason = 'Application automatically rejected due to account deletion';
                $application->save();
            }
            Log::info("Auto-rejected {$pendingAdoptions->count()} pending adoption applications");

            /**
             * ==============================
             * AUTO-REJECT PENDING SURRENDER APPLICATIONS
             * ==============================
             * Reject applications with statuses: to be confirmed, confirmed
             */
            Log::info("Auto-rejecting pending surrender applications...");
            $pendingSurrenders = \App\Models\SurrenderApplication::where('user_id', $userId)
                ->whereIn('status', ['to be confirmed', 'confirmed'])
                ->get();

            foreach ($pendingSurrenders as $application) {
                $application->status = 'rejected';
                $application->reject_reason = 'Application automatically rejected due to account deletion';
                $application->save();
            }
            Log::info("Auto-rejected {$pendingSurrenders->count()} pending surrender applications");

            /**
             * ==============================
             * AUTO-REJECT PENDING ANIMAL ABUSE REPORTS
             * ==============================
             * Reject reports with status: pending
             */
            Log::info("Auto-rejecting pending animal abuse reports...");
            $pendingAbuseReports = \App\Models\AnimalAbuseReport::where('user_id', $userId)
                ->where('status', 'pending')
                ->get();

            foreach ($pendingAbuseReports as $report) {
                $report->status = 'rejected';
                $report->reject_reason = 'Report automatically rejected due to account deletion';
                $report->save();
            }
            Log::info("Auto-rejected {$pendingAbuseReports->count()} pending animal abuse reports");

            /**
             * ==============================
             * AUTO-REJECT PENDING MISSING PET REPORTS
             * ==============================
             * Reject reports with status: pending
             */
            Log::info("Auto-rejecting pending missing pet reports...");
            $pendingMissingReports = \App\Models\MissingPetReport::where('user_id', $userId)
                ->where('status', 'pending')
                ->get();

            foreach ($pendingMissingReports as $report) {
                $report->status = 'rejected';
                $report->reject_reason = 'Report automatically rejected due to account deletion';
                $report->save();
            }
            Log::info("Auto-rejected {$pendingMissingReports->count()} pending missing pet reports");

            /**
             * ==============================
             * SOFT DELETE ADOPTION APPLICATIONS
             * ==============================
             * Note: Files are kept on disk for audit purposes
             * They are only soft-deleted in the database
             */
            Log::info("Soft deleting adoption applications...");
            \App\Models\AdoptionApplication::where('user_id', $userId)->delete();
            Log::info("Soft deleted {$adoptionCount} adoption applications");

            /**
             * ==============================
             * SOFT DELETE SURRENDER APPLICATIONS
             * ==============================
             */
            Log::info("Soft deleting surrender applications...");
            \App\Models\SurrenderApplication::where('user_id', $userId)->delete();
            Log::info("Soft deleted {$surrenderCount} surrender applications");

            /**
             * ==============================
             * SOFT DELETE ANIMAL ABUSE REPORTS
             * ==============================
             */
            Log::info("Soft deleting animal abuse reports...");
            \App\Models\AnimalAbuseReport::where('user_id', $userId)->delete();
            Log::info("Soft deleted {$abuseCount} animal abuse reports");

            /**
             * ==============================
             * SOFT DELETE MISSING PET REPORTS
             * ==============================
             */
            Log::info("Soft deleting missing pet reports...");
            \App\Models\MissingPetReport::where('user_id', $userId)->delete();
            Log::info("Soft deleted {$missingCount} missing pet reports");

            /**
             * ==============================
             * SOFT DELETE BUG REPORTS
             * ==============================
             */
            Log::info("Soft deleting bug reports...");
            \App\Models\BugReport::where('user_id', $userId)->delete();
            Log::info("Soft deleted {$bugReportCount} bug reports");

            /**
             * ==============================
             * SOFT DELETE USER ACCOUNT
             * ==============================
             * The User model's delete() method will automatically:
             * 1. Append '_deleted_timestamp' to username
             * 2. Soft delete the record
             * This prevents username reuse while allowing email reuse
             */
            $user->delete();

            Log::info("User account soft deleted successfully");
            Log::info("Username '{$originalUsername}' archived and permanently blocked from reuse");

            /**
             * ==============================
             * SEND ACCOUNT DELETION NOTIFICATION
             * ==============================
             */
            try {
                Notification::route('mail', $userEmail)->notify(new AccountDeleted());
            } catch (\Exception $e) {
                Log::warning('Failed to send account deletion notification: ' . $e->getMessage());
            }

            /**
             * ==============================
             * LOGOUT AND CLEANUP SESSION
             * ==============================
             */
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flush();

            return redirect('/login')->with('success', 'Your account has been permanently deleted. You may register again with the same email, but your username is no longer available.');
        } catch (\Exception $e) {
            Log::error('Account deletion failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Failed to delete account: ' . $e->getMessage());
        }
    }

    public function setupPassword(Request $request)
    {
        $request->validate([
            'settings_password' => [
                'required',
                'confirmed',
                Password::min(6)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->settings_password),
            'has_set_password' => true,
        ]);

        // Record audit trail ONLY if the user is admin/superadmin
        if ($user->isAdmin || $user->isSuperAdmin) {
            $this->recordAuditTrail(
                'admin_setup_password',
                "Admin set up their password for the first time",
                [
                    'admin_id' => $user->id,
                    'admin_username' => $user->username,
                    'admin_role' => $user->isSuperAdmin ? 'SuperAdmin' : 'Admin',
                    'admin_email' => $user->email
                ],
                $request
            );
        }

        $user->notify(new PasswordChanged());

        return redirect()->back()
            ->with('settings-success', 'Password set successfully!')
            ->withFragment('settingsModal?tab=password-tab');
    }

    // ADMIN SPECIFIC SETTINGS METHODS
    public function adminUpdateEmail(Request $request)
    {
        $user = $request->user();

        // Check if user has set up a password first
        if (!$user->has_set_password || empty($user->password)) {
            return back()->withErrors([
                'email' => 'You must set up a password before you can change your email address.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        $request->validate([
            'email_current_password' => ['required', 'current_password'],
            'email' => ['required', 'email'],
        ]);

        $newEmail = strtolower($request->email);
        $currentUserId = Auth::id();

        // Block emails with plus addressing (+) completely
        if (strpos($newEmail, '+') !== false) {
            return back()->withErrors([
                'email' => 'Email addresses with plus signs (+) are not allowed.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        // Check if email already exists among active users (excluding current user)
        // Soft-deleted users are not checked - emails can be reused after deletion
        $existingUser = User::where('id', '!=', $currentUserId)
            ->where('email', $newEmail)
            ->exists();

        if ($existingUser) {
            return back()->withErrors([
                'email' => 'An account with this email address already exists.',
            ])->withFragment('settingsModal?tab=account-tab');
        }

        $oldEmail = $user->email;
        $user->email = $newEmail;
        $user->email_verified_at = null;
        $user->save();

        // Record audit trail for admin email change
        $this->recordAuditTrail(
            'admin_update_email',
            "Admin updated their email from {$oldEmail} to {$newEmail}",
            [
                'admin_id' => $user->id,
                'admin_username' => $user->username,
                'admin_role' => $user->isSuperAdmin ? 'SuperAdmin' : 'Admin',
                'old_email' => $oldEmail,
                'new_email' => $newEmail
            ],
            $request
        );

        $user->sendEmailVerificationNotification();

        if (config('mail.old_email_notification')) {
            Notification::route('mail', $oldEmail)->notify(new EmailChanged($user));
        }

        return back()->with('settings-success', 'Email updated successfully! Please verify your new email address.')
            ->withFragment('settingsModal?tab=account-tab');
    }

    public function adminUpdatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                Password::min(6)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Record audit trail for admin password change
        $this->recordAuditTrail(
            'admin_update_password',
            "Admin updated their password",
            [
                'admin_id' => $user->id,
                'admin_username' => $user->username,
                'admin_role' => $user->isSuperAdmin ? 'SuperAdmin' : 'Admin',
                'admin_email' => $user->email
            ],
            $request
        );

        $user->notify(new PasswordChanged());

        return back()->with('settings-success', 'Password updated successfully!')
            ->withFragment('settingsModal?tab=password-tab');
    }

    public function adminSetupPassword(Request $request)
    {
        $request->validate([
            'settings_password' => [
                'required',
                'confirmed',
                Password::min(6)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->settings_password),
            'has_set_password' => true,
        ]);

        // Record audit trail for admin password setup
        $this->recordAuditTrail(
            'admin_setup_password',
            "Admin set up their password for the first time",
            [
                'admin_id' => $user->id,
                'admin_username' => $user->username,
                'admin_role' => $user->isSuperAdmin ? 'SuperAdmin' : 'Admin',
                'admin_email' => $user->email
            ],
            $request
        );

        $user->notify(new PasswordChanged());

        return redirect()->back()
            ->with('settings-success', 'Password set successfully!')
            ->withFragment('settingsModal?tab=password-tab');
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
