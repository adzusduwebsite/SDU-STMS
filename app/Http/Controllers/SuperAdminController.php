<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()->route('superadmin.accounts');
        }

        return view('superadmin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $superAdmin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        if (! $superAdmin || ! Hash::check($data['password'], $superAdmin->password)) {
            throw ValidationException::withMessages([
                'password' => 'Incorrect super admin password.',
            ]);
        }

        Auth::login($superAdmin);
        $request->session()->regenerate();
        AuditService::record($superAdmin, 'superadmin-login', 'Super Admin logged in.');

        return redirect()->route('superadmin.accounts');
    }

    public function accounts(Request $request): View
    {
        $users = User::with('office')
            ->where('role', '!=', User::ROLE_SUPER_ADMIN)
            ->orderByRaw("CASE role WHEN 'unit_director' THEN 1 WHEN 'office_head' THEN 2 WHEN 'staff' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => $users->count(),
            'active' => $users->where('status', User::STATUS_ACTIVE)->count(),
            'pending' => $users->where('status', User::STATUS_PENDING)->count(),
            'director' => $users->where('role', User::ROLE_DIRECTOR)->count(),
        ];

        return view('superadmin.accounts', compact('users', 'stats'));
    }

    public function updatePassword(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);

        AuditService::record($request->user(), 'superadmin-password-reset', 'Super Admin changed the password for '.$user->name.' ('.$user->email.').');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Password updated for '.$user->name.'.']);
        }

        return back()->with('status', 'Password updated for '.$user->name.'.');
    }

    public function purgeDemoData(Request $request): JsonResponse|RedirectResponse
    {
        Artisan::call('stms:purge-demo-data', ['--force' => true]);

        AuditService::record($request->user(), 'superadmin-purge', 'Super Admin removed demo data for turnover.');

        $message = 'Demo data removed. Offices, catalogs, and the Super Admin account were kept. Set SEED_DEMO_DATA=false in Render to prevent demo seeding on restart.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }
}
