<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(string $panel)
    {
        abort_unless(in_array($panel, ['admin', 'customer'], true), 404);
        if (Auth::guard($panel)->check()) {
            return redirect()->route($panel.'.dashboard');
        }

        return view('auth.login', compact('panel'));
    }

    public function login(Request $request, string $panel)
    {
        abort_unless(in_array($panel, ['admin', 'customer'], true), 404);
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        $expectedRole = $panel === 'admin' ? 1 : 0;
        $user = User::where('email', $credentials['email'])->first();

        $guard = Auth::guard($panel);

        if (! $user || (int) $user->role !== $expectedRole || ! $guard->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The email or password is incorrect, or this account cannot access this panel.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('active_panel', $panel);
        return redirect()->route($expectedRole === 1 ? 'admin.dashboard' : 'customer.dashboard');
    }

    public function logout(Request $request, string $panel)
    {
        abort_unless(in_array($panel, ['admin', 'customer'], true), 404);

        Auth::guard($panel)->logout();
        $otherPanel = $panel === 'admin' ? 'customer' : 'admin';

        if (Auth::guard($otherPanel)->check()) {
            $request->session()->put('active_panel', $otherPanel);
        } else {
            $request->session()->forget('active_panel');
        }

        // Keep the other panel's guard data in this session intact.
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route($panel.'.login');
    }
}
