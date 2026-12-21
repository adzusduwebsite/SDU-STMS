<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The email or password is incorrect.',
            ]);
        }

        if ($user->role === User::ROLE_SUPER_ADMIN) {
            throw ValidationException::withMessages([
                'email' => 'Please use the super admin login page.',
            ]);
        }

        if ($user->status === User::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'email' => 'Your account is still awaiting Director approval.',
            ]);
        }

        if ($user->status === User::STATUS_REJECTED) {
            $reason = $user->rejection_reason ? ' Reason: '.$user->rejection_reason : '';
            throw ValidationException::withMessages([
                'email' => 'Your account request was rejected.'.$reason,
            ]);
        }

        if ($user->status !== User::STATUS_ACTIVE) {
            throw ValidationException::withMessages([
                'email' => 'Your account is not active. Please contact the Unit Director.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        AuditService::record($user, 'login', $user->name.' logged in.');

        return redirect()->intended(route($user->dashboardRoute()));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            AuditService::record($user, 'logout', $user->name.' logged out.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
