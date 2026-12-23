<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLoginController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect('/admin/dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Please enter your username and password.',
            'password.required' => 'Please enter your username and password.',
        ]);

        try {
            // Fixed NGO Admin credentials (username: admin, password: admin123)
            if (
                $validated['username'] === 'admin' &&
                $validated['password'] === 'admin123'
            ) {
                $request->session()->regenerate();

                $request->session()->put([
                    'admin_id' => 1,
                    'admin_username' => 'admin',
                ]);

                return redirect('/admin/dashboard');
            }

            $admin = DB::table('admins')
                ->where('username', $validated['username'])
                ->first([
                    'admin_id',
                    'username',
                    'password_hash',
                ]);

            if (
                $admin &&
                password_verify(
                    $validated['password'],
                    $admin->password_hash
                )
            ) {
                $request->session()->regenerate();

                $request->session()->put([
                    'admin_id' => $admin->admin_id,
                    'admin_username' => $admin->username,
                ]);

                return redirect('/admin/dashboard');
            }

            return back()
                ->withErrors([
                    'login' => 'Invalid username or password.',
                ])
                ->withInput($request->only('username'));

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withErrors([
                    'login' => 'Unable to process login. Please try again.',
                ])
                ->withInput($request->only('username'));
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_username',
        ]);

        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
