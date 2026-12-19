<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CompetencyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function director(Request $request): View
    {
        $user = $request->user();
        $displayName = $user->name;
        $email = $user->email;
        $contactNumber = $user->contact_number ?? '';
        $initials = $this->initials($displayName);

        $activityStats = [
            ['value' => User::whereIn('role', ['staff', 'office_head'])->where('status', 'active')->count(), 'label' => 'Total staff managed'],
            ['value' => User::where('status', 'pending')->count(), 'label' => 'Pending approvals'],
            ['value' => Assignment::count(), 'label' => 'Trainings assigned'],
        ];

        return view('unit-director.profile', compact('user', 'displayName', 'email', 'contactNumber', 'initials', 'activityStats'));
    }

    public function officeHead(Request $request): View
    {
        $user = $request->user();
        $displayName = $user->name;
        $email = $user->email;
        $contactNumber = $user->contact_number ?? '';
        $initials = $this->initials($displayName);
        $officeCode = $user->officeCode;

        return view('office-head.profile', compact('user', 'displayName', 'email', 'contactNumber', 'initials', 'officeCode'));
    }

    public function staff(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $competencies = $competencyService->cardsForUser($user)->all();
        $competencyTags = collect($competencies)->where('type', 'competency')->pluck('name')->values()->all();
        $knowledgeTags = collect($competencies)->where('type', 'knowledge')->pluck('name')->values()->all();
        $contactNumber = $user->contact_number ?? '';

        return view('staff.profile', compact('user', 'officeCode', 'contactNumber', 'competencies', 'competencyTags', 'knowledgeTags'));
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'contact_number' => ['nullable', 'string', 'max:40'],
            'employment_status' => ['nullable', 'string', 'max:60'],
            'job_function' => ['nullable', 'string', 'max:120'],
        ]);

        $user->update([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'contact_number' => $data['contact_number'] ?? null,
            'employment_status' => $data['employment_status'] ?? null,
            'job_function' => $data['job_function'] ?? null,
        ]);

        AuditService::record($user, 'profile-update', 'Updated profile details.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Profile details saved.']);
        }

        return back()->with('status', 'Profile details saved.');
    }

    public function updatePassword(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8'],
            'confirmPassword' => ['required', 'string', 'same:newPassword'],
        ]);

        if (! Hash::check($data['currentPassword'], $user->password)) {
            throw ValidationException::withMessages([
                'currentPassword' => 'The current password is incorrect.',
            ]);
        }

        $user->update(['password' => Hash::make($data['newPassword'])]);
        AuditService::record($user, 'password-change', 'Changed account password.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Your password has been updated.']);
        }

        return back()->with('status', 'Your password has been updated.');
    }

    public function updatePreferences(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $emailAlerts = $request->boolean('email_alerts');
        $inAppAlerts = $request->boolean('in_app_alerts');

        $user->update([
            'notify_email' => $emailAlerts,
            'notify_system' => $inAppAlerts,
        ]);

        AuditService::record($user, 'profile-update', 'Updated notification preferences.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Preferences saved.']);
        }

        return back()->with('status', 'Preferences saved.');
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? 'U';
        $last = count($parts) > 1 ? $parts[count($parts) - 1] : '';

        return strtoupper(substr($first, 0, 1).substr($last, 0, 1));
    }
}
