<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function send(
        ?User $sender,
        string $type,
        string $title,
        string $message,
        string $scope,
        ?int $recipientUserId = null,
        ?int $recipientOfficeId = null,
    ): Notification {
        return Notification::create([
            'sender_id' => $sender?->id,
            'type' => $type,
            'title' => mb_substr($title, 0, 100),
            'message' => mb_substr($message, 0, 1000),
            'recipient_scope' => $scope,
            'recipient_user_id' => $recipientUserId,
            'recipient_office_id' => $recipientOfficeId,
        ]);
    }

    public static function push(
        ?User $sender,
        string $type,
        string $title,
        string $message,
        string $scope,
        ?int $recipientUserId = null,
        ?int $recipientOfficeId = null,
    ): Notification {
        return app(self::class)->send($sender, $type, $title, $message, $scope, $recipientUserId, $recipientOfficeId);
    }

    public function notifyAccountStatus(User $account, string $status, ?string $reason = null, ?User $actor = null): void
    {
        $scope = $status === User::STATUS_ACTIVE
            ? 'Your account has been approved. You can now log in and use SDU-STMS.'
            : 'Your account request was rejected.'.($reason ? ' Reason: '.$reason : '');

        $this->send(
            $actor,
            'account_status',
            $status === User::STATUS_ACTIVE ? 'Account approved' : 'Account request rejected',
            $scope,
            'user',
            $account->id,
        );
    }

    /**
     * @param  Collection<int, AssignmentAssignee>  $assignees
     */
    public function notifyAssignment(Assignment $assignment, Collection $assignees, User $actor): void
    {
        foreach ($assignees as $assignee) {
            $this->send(
                $actor,
                'assignment',
                'New training assignment',
                'You have been assigned to "'.$assignment->title.'" with deadline '.$assignment->deadline->format('M j, Y').'.',
                'user',
                $assignee->user_id,
            );
        }
    }

    public function notifyCertificateUploaded(AssignmentAssignee $assignee, User $actor): void
    {
        $assignee->loadMissing('assignment', 'user');
        $assignment = $assignee->assignment;

        if ($assignment && $assignment->assigned_by && $assignment->assigned_by !== $actor->id) {
            $this->send(
                $actor,
                'certificate_upload',
                'Certificate uploaded',
                $actor->name.' uploaded a certificate for "'.$assignment->title.'". The assignment is now completed.',
                'user',
                $assignment->assigned_by,
            );
        }
    }

    public function notifyPartnerExpiring($partner, int $daysLeft): void
    {
        $title = 'Partner agreement expiring';
        $message = $partner->name.' agreement expires on '.$partner->expiry_date->format('M j, Y').' ('.max(0, $daysLeft).' days left).';

        $exists = Notification::where('type', 'partner_expiry')
            ->where('message', $message)
            ->whereDate('created_at', today())
            ->exists();

        if ($exists) {
            return;
        }

        $this->send(null, 'partner_expiry', $title, $message, 'director');
        $this->send(null, 'partner_expiry', $title, $message, 'office', null, $partner->lead_office_id);
    }

    /**
     * @return Collection<int, Notification>
     */
    public function visibleFor(User $user): Collection
    {
        return Notification::visibleTo($user)
            ->with('sender')
            ->latest()
            ->limit(50)
            ->get();
    }
}
