<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate user using Laravel Breeze's login form
        $request->authenticate();

        // Regenerate session for security
        $request->session()->regenerate();

        // ✅ Check if user has selected a role yet
        if (auth()->user()->role === null) {
            return redirect('/select-role');
        }

        // ✅ If role exists, go to dashboard
        return redirect()->intended('/dashboard');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Log user out
        Auth::guard('web')->logout();

        // Invalidate session & regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // ✅ Redirect to home (login or landing)
        return redirect('/');
    }
}
