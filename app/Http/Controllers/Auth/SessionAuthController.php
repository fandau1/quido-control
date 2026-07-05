<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class SessionAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'username' => 'Invalid credentials.',
                ])
                ->onlyInput('username');
        }

        // Přihlášení proběhlo, ale ověříme, že jde o admina
        if (Auth::user()->role !== Role::ADMIN) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'username' => 'You do not have permission to access the admin panel.',
                ])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        Auth::user()->forceFill([
            'last_login_at' => now(),
        ])->save();

        return redirect()->intended('/admin/devices');
    }


    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
