<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function login(): View
    {
        return view('Authentication.login');
    }

    public function process_login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->string('username')->toString();
        $user = User::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if ($user && (int) $user->status === 0) {
            return redirect()->back()
                ->withInput($request->only('username'))
                ->with('danger', 'Your account has been deactivated. Please contact an administrator.');
        }

        $credentials = [
            'username' => $user?->username ?? $identifier,
            'password' => $request->input('password'),
            'status'   => 1,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $destination = Auth::user()->isAdmin() ? 'admin.dashboard' : 'user.home';

            return redirect()->route($destination)
                ->with('success', 'Welcome, ' . Auth::user()->full_name . '!');
        }

        return redirect()->back()
            ->withInput($request->only('username'))
            ->with('danger', 'Invalid username or password.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
