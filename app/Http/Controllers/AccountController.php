<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\Category;
use App\Models\TrainingRecord;
use App\Models\User;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $officeColors = [
            'ACCA' => '#F59E0B',
            'ACES' => '#10B981',
            'ACLG' => '#EF4444',
            'APC' => '#06B6D4',
            'CCES' => '#8B5CF6',
            'ALTEC' => '#F97316',
            'SDU' => '#4318FF',
        ];
        $officeOptions = ['ACCA', 'ACES', 'ACLG', 'APC', 'CCES', 'ALTEC', 'SDU'];

        $pendingRequests = User::with('office')
            ->where('status', User::STATUS_PENDING)
            ->orderBy('created_at')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'office' => $user->office?->code ?? 'SDU',
                'time' => $user->created_at?->diffForHumans(),
            ])->all();

        $approvedAccounts = User::with('office')
            ->where('status', User::STATUS_ACTIVE)
            ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'office' => $user->office?->code ?? 'SDU',
                'date' => $user->updated_at?->format('M j, Y'),
                'trainings' => $user->trainingRecords()->count(),
            ])->all();

        $rejectedAccounts = User::with('office')
            ->where('status', User::STATUS_REJECTED)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'office' => $user->office?->code ?? 'SDU',
                'date' => $user->updated_at?->format('M j, Y'),
                'reason' => $user->rejection_reason ?: 'No reason provided',
            ])->all();

        $trainingOptions = Category::ofType(Category::TYPE_TRAINING)
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->all();
        if ($trainingOptions === []) {
            $trainingOptions = TrainingRecord::query()->distinct()->pluck('title')->all();
        }

        $trainingRoles = TrainingRecord::ROLES;

        $rejectionReasons = [
            'Duplicate registration',
            'Invalid or unofficial email address',
            'Not authorized for the requested office',
            'Incomplete account information',
            'Other',
        ];

        $pendingCount = count($pendingRequests);

        return view('unit-director.pending-approvals', compact(
            'officeColors',
            'officeOptions',
            'pendingRequests',
            'approvedAccounts',
            'rejectedAccounts',
            'trainingOptions',
            'trainingRoles',
            'rejectionReasons',
            'pendingCount',
        ));
    }

    public function approve(Request $request, User $account, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isDirector(), 403);
        abort_unless($account->status === User::STATUS_PENDING, 422, 'This account is not pending approval.');

        $account->update([
            'status' => User::STATUS_ACTIVE,
            'rejection_reason' => null,
        ]);

        $notifications->notifyAccountStatus($account, User::STATUS_ACTIVE, null, $request->user());
        AuditService::record($request->user(), 'account-approval', 'Approved account for '.$account->name.' ('.($account->office?->code ?? 'SDU').').');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $account->name.' was approved.',
                'account' => [
                    'id' => $account->id,
                    'name' => $account->name,
                    'office' => $account->office?->code ?? 'SDU',
                    'date' => now()->format('M j, Y'),
                    'trainings' => 0,
                ],
            ]);
        }

        return back()->with('status', $account->name.' was approved.');
    }

    public function reject(Request $request, User $account, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isDirector(), 403);
        abort_unless($account->status === User::STATUS_PENDING, 422, 'This account is not pending approval.');

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $reason = trim($data['reason']);
        if (! empty($data['notes'])) {
            $reason .= ' — '.trim($data['notes']);
        }

        $account->update([
            'status' => User::STATUS_REJECTED,
            'rejection_reason' => $reason,
        ]);

        $notifications->notifyAccountStatus($account, User::STATUS_REJECTED, $reason, $request->user());
        AuditService::record($request->user(), 'account-rejection', 'Rejected account request from '.$account->name.' ('.$account->email.').');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $account->name.'\'s request was rejected.',
                'account' => [
                    'id' => $account->id,
                    'name' => $account->name,
                    'email' => $account->email,
                    'office' => $account->office?->code ?? 'SDU',
                    'date' => now()->format('M j, Y'),
                    'reason' => $reason,
                ],
            ]);
        }

        return back()->with('status', $account->name.'\'s request was rejected.');
    }

    public function remove(Request $request, User $account): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isDirector(), 403);
        abort_if($account->isDirector(), 422, 'The Unit Director account cannot be removed.');

        $name = $account->name;
        $account->update(['status' => User::STATUS_INACTIVE]);
        $account->delete();

        AuditService::record($request->user(), 'account-removal', 'Removed account '.$name.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $name.'\'s account was removed.']);
        }

        return back()->with('status', $name.'\'s account was removed.');
    }

    public function assignTraining(Request $request, User $account, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()->isDirector(), 403);

        $data = $request->validate([
            'training' => ['required', 'string', 'max:200'],
            'date' => ['required', 'date'],
            'role' => ['required', Rule::in(Assignment::ROLE_OPTIONS)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $categoryId = Category::where('type', Category::TYPE_TRAINING)->where('name', $data['training'])->value('id')
            ?? Category::ofType(Category::TYPE_TRAINING)->value('id');

        abort_unless($categoryId, 422, 'Create a training category first.');

        $assignment = Assignment::create([
            'assigned_by' => $request->user()->id,
            'category_id' => $categoryId,
            'title' => $data['training'],
            'description' => ! empty($data['notes']) ? trim($data['notes']) : 'Training assigned by the Unit Director.',
            'deadline' => $data['date'],
            'nature' => 'Internal',
            'scope' => 'Local',
            'venue' => 'To be announced',
        ]);

        $assignee = AssignmentAssignee::create([
            'assignment_id' => $assignment->id,
            'user_id' => $account->id,
            'role' => $data['role'],
            'status' => AssignmentAssignee::STATUS_PENDING,
        ]);

        $notifications->notifyAssignment($assignment, collect([$assignee]), $request->user());
        AuditService::record($request->user(), 'assignment', 'Assigned training "'.$assignment->title.'" to '.$account->name.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Training assigned to '.$account->name.'.']);
        }

        return back()->with('status', 'Training assigned to '.$account->name.'.');
    }
}
