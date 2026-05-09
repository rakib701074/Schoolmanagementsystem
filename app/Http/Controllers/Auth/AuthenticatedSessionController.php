<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Enums\UserRole;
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
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     return redirect()->intended(route('dashboard', absolute: false));
    // }



    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     $user = auth()->user();

    //     switch ($user->role) {

    //         case 'admin':
    //             return redirect('/dashboard');

    //         case 'teacher':
    //             return redirect('/teacher/dashboard');

    //         case 'student':
    //             return redirect('/student/dashboard');

    //         case 'parent':
    //             return redirect('/parent/dashboard');

    //         default:
    //             return redirect('/');
    //     }
    // }




    //    public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     $user = auth()->user();

    //     return match ($user->role) {

    //         UserRole::ADMIN->value
    //             => redirect()->route('dashboard'),

    //         UserRole::TEACHER->value
    //             => redirect()->route('teachers'),

    //         UserRole::STUDENT->value
    //             => redirect()->route('students'),

    //         UserRole::PARENT->value
    //             => redirect()->route('parents'),

    //         default
    //             => redirect('/'),
    //     };
    // }



    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     $user = auth()->user();

    //     return match ($user->role) {

    //         UserRole::ADMIN->value
    //         => redirect()->route('dashboard'),

    //         UserRole::TEACHER->value
    //         => redirect()->route('teachers'),

    //         UserRole::STUDENT->value
    //         => redirect()->route('students'),

    //         UserRole::PARENT->value
    //         => redirect()->route('parents'),

    //         default
    //         => redirect('/'),
    //     };
    // }



    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        // selected role from login form
        $selectedRole = $request->role;

        // role mismatch
        if ($user->role?->value !== $selectedRole) {

            Auth::logout();

            return back()->withErrors([
                'role' => 'Invalid role selected.'
            ]);
        }

        return match ($user->role) {

            UserRole::ADMIN
            => redirect()->route('dashboard'),

            UserRole::TEACHER
            => redirect()->route('teachers'),

            UserRole::STUDENT
            => redirect()->route('students'),

            UserRole::PARENT
            => redirect()->route('parents'),

            default
            => redirect('/'),
        };
    }



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
