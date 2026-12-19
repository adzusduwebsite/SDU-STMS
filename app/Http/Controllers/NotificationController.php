<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request, NotificationService $notifications): JsonResponse
    {
        $items = $notifications->visibleFor($request->user())->map(fn ($notification) => [
            'id' => $notification->id,
            'type' => $notification->type,
            'title' => $notification->title,
            'message' => $notification->message,
            'sender' => $notification->sender?->name ?? 'System',
            'created_at' => $notification->created_at?->diffForHumans(),
            'created_date' => $notification->created_at?->format('M j, Y g:i A'),
        ])->values();

        return response()->json(['notifications' => $items]);
    }

    public function send(Request $request, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'recipients' => ['required', 'string', 'in:all,office-heads,staff,specific,director,office-staff'],
            'specific_recipient' => ['nullable', 'string'],
            'title' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $scope = null;
        $recipientUserId = null;
        $recipientOfficeId = null;

        if ($user->isDirector()) {
            $scope = match ($data['recipients']) {
                'all' => 'all_users',
                'office-heads' => 'all_office_heads',
                'staff' => 'all_staff',
                'specific' => 'user',
                default => null,
            };

            if ($data['recipients'] === 'specific') {
                $target = $this->resolveRecipient($data['specific_recipient'] ?? null);
                abort_unless($target, 422, 'Choose a valid specific recipient.');
                $recipientUserId = $target->id;
            }
        } elseif ($user->isOfficeHead()) {
            $scope = match ($data['recipients']) {
                'director' => 'director',
                'staff', 'office-staff' => 'office_staff',
                'specific' => 'user',
                default => null,
            };

            if ($scope === 'office_staff') {
                $recipientOfficeId = $user->office_id;
            }

            if ($data['recipients'] === 'specific') {
                $target = $this->resolveRecipient($data['specific_recipient'] ?? null);
                abort_unless($target && $target->office_id === $user->office_id, 422, 'Choose a specific recipient from your office.');
                $recipientUserId = $target->id;
            }
        }

        abort_unless($scope, 403, 'You are not allowed to send notifications.');

        $notification = $notifications->send(
            $user,
            'announcement',
            trim($data['title']),
            trim($data['message']),
            $scope,
            $recipientUserId,
            $recipientOfficeId,
        );

        AuditService::record($user, 'notification', 'Sent notification: '.$notification->title.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Notification sent.', 'id' => $notification->id]);
        }

        return back()->with('status', 'Notification sent.');
    }

    private function resolveRecipient(?string $value): ?User
    {
        if (! $value) {
            return null;
        }

        if (ctype_digit($value)) {
            return User::where('status', User::STATUS_ACTIVE)->find((int) $value);
        }

        return User::where('status', User::STATUS_ACTIVE)->where('name', $value)->first();
    }
}
