<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ForgotPasswordController extends Controller
{
    public function showForgotPassword()
    {
        return view('auth.forgot');
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $email = strtolower(trim($validated['email']));

        $user = DB::table('users')
            ->where('email', $email)
            ->first(['user_id', 'full_name', 'email']);

        // Use a generic response so the page does not reveal whether an account exists.
        if (!$user) {
            return back()->with(
                'success',
                'If an account exists for this email address, a password reset link will be sent.'
            );
        }

        $token = bin2hex(random_bytes(32));
        $resetLink = url('/reset-password') . '?token=' . urlencode($token);

        try {
            DB::transaction(function () use ($user, $token) {
                DB::table('password_resets')
                    ->where('user_id', $user->user_id)
                    ->delete();

                DB::table('password_resets')->insert([
                    'user_id' => $user->user_id,
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => now()->addHour(),
                    'used_at' => null,
                    'created_at' => now(),
                ]);
            });

            Mail::send('emails.password-reset', [
                'name' => $user->full_name,
                'resetLink' => $resetLink,
            ], function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('AESS | Reset Your Password');
            });

            return back()->with(
                'success',
                'A password reset link has been sent to your email address. Please check your inbox or spam folder.'
            );
        } catch (Throwable $e) {
            DB::table('password_resets')
                ->where('user_id', $user->user_id)
                ->delete();

            report($e);

            return back()->withErrors([
                'email' => 'We could not send the email right now. Please check your email settings and try again.',
            ])->withInput();
        }
    }
}
