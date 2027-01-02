<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class ForgotPasswordController extends Controller
{
    // Display Forgot Password Page
    public function showForgotPassword()
    {
        return view('auth.forgot');
    }

    // Send Password Reset Email
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $email = $validated['email'];

        $user = DB::table('users')
            ->where('email', $email)
            ->first(['user_id', 'full_name']);

        if (!$user) {
            return back()
                ->withErrors([
                    'email' => 'No account found with this email address.',
                ])
                ->withInput();
        }

        try {
            // Generate secure random token
            $token = bin2hex(random_bytes(32));

            // Hash token before storing
            $tokenHash = hash('sha256', $token);

            // Token expires after 1 hour
            $expiresAt = now()->addHour();

            // Delete previous reset requests
            DB::table('password_resets')
                ->where('user_id', $user->user_id)
                ->delete();

            // Save new reset token
            DB::table('password_resets')->insert([
                'user_id' => $user->user_id,
                'token_hash' => $tokenHash,
                'expires_at' => $expiresAt,
                'created_at' => now(),
            ]);

            // Generate reset link
            $resetLink = url('/reset-password') . '?token=' . urlencode($token);

            // Email content
            $htmlBody = "
                <h2>Password Reset Request</h2>

                <p>Hello " . e($user->full_name) . ",</p>

                <p>We received a request to reset your AESS account password.</p>

                <p>Click the link below to reset your password:</p>

                <p>
                    <a href='" . e($resetLink) . "'
                       style='background-color:#527c9d;
                              color:white;
                              padding:12px 20px;
                              text-decoration:none;
                              border-radius:6px;
                              display:inline-block;'>
                        Reset Password
                    </a>
                </p>

                <p>This link will expire in 1 hour.</p>

                <p>If you did not request a password reset, please ignore this email.</p>

                <p>Regards,<br>AESS Support System</p>
            ";

            // Send email using Laravel Mail
            Mail::html($htmlBody, function ($message) use ($email) {
                $message->to($email)
                    ->subject('AESS - Password Reset Request');
            });

            return back()->with(
                'success',
                'A password reset link has been sent to your email address.'
            );

        } catch (Throwable $e) {

            // Remove token if email sending fails
            DB::table('password_resets')
                ->where('user_id', $user->user_id)
                ->delete();

            report($e);

            return back()->withErrors([
                'email' => 'Unable to send the reset email. Please try again later.',
            ])->withInput();
        }
    }
}
