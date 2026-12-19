<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->dashboardRoute());
        }

        $offices = Office::orderBy('code')->get();

        return view('auth.register', compact('offices'));
    }

    public function store(Request $request, NotificationService $notifications): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'office' => ['required', 'string', 'exists:offices,code'],
        ]);

        $office = Office::where('code', strtoupper($data['office']))->firstOrFail();

        $user = User::create([
            'office_id' => $office->id,
            'name' => trim($data['full_name']),
            'email' => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_STAFF,
            'status' => User::STATUS_PENDING,
        ]);

        AuditService::record(null, 'registration', $user->name.' submitted a registration request for '.$office->code.'.');

        $notifications->send(
            null,
            'account_status',
            'New account request',
            $user->name.' ('.$user->email.') requested access for '.$office->code.'.',
            'director',
        );

        return redirect()->route('login')->with(
            'status',
            'Registration submitted successfully! Please wait for administrator approval.'
        );
    }
}
