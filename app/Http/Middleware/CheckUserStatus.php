<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Ensure the currently authenticated user is still Active (status = 1).
     * If the user was deactivated in the database, log them out immediately.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $status = User::where('userid', Auth::id())->value('status');

            if ($status === null || (int) $status !== 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Your account has been deactivated (Status: Inactive).',
                    ], 401);
                }

                return redirect()->route('login')
                    ->with('danger', 'Your account has been deactivated (Status: Inactive). You have been logged out.');
            }
        }

        return $next($request);
    }
}

