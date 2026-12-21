<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\AssignmentCompetency;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\User;
use App\Services\AuditService;
use App\Services\CompetencyService;
use App\Services\FileStorageService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function directorIndex(Request $request, CompetencyService $competencyService): View
    {
        $offices = ['SDU', 'ACCA', 'ACES', 'ACLG', 'APC', 'CCES', 'ALTEC'];
        $officeColors = DashboardController::OFFICE_COLORS;
        $assignmentOfficeOptions = array_values(array_unique(array_merge(['SDU'], $offices)));

        $trainingCategories = Category::ofType(Category::TYPE_TRAINING)
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $requiredSkillOptions = Category::ofType(Category::TYPE_COMPETENCY)
            ->where('is_active', true)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $officeUsers = User::with('office')
            ->whereIn('role', [User::ROLE_STAFF, User::ROLE_OFFICE_HEAD])
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $profiles = $competencyService->staffProfiles($officeUsers);

        $officeStaffOptions = [];
        foreach ($assignmentOfficeOptions as $office) {
            $officeStaffOptions[$office] = [];
        }

        foreach ($profiles as $profile) {
            $office = $profile['office'] ?? 'SDU';
            $officeStaffOptions[$office][] = [
                'id' => $profile['id'],
                'name' => $profile['name'],
                'office' => $office,
                'facilitated' => $profile['facilitated'],
                'participated' => $profile['participated'],
                'organize' => $profile['organized'],
                'speaker' => $profile['speaker'],
                'history' => array_map(fn ($event) => [
                    'role' => $event['role'],
                    'date' => $event['iso_date'],
                ], $profile['events']),
            ];
        }

        $assignments = $this->assignmentRows();

        return view('unit-director.training-assignments', compact(
            'offices',
            'officeColors',
            'assignmentOfficeOptions',
            'trainingCategories',
            'requiredSkillOptions',
            'officeStaffOptions',
            'assignments',
        ));
    }

    public function store(Request $request, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'string', Rule::exists('categories', 'name')->where('type', Category::TYPE_TRAINING)],
            'deadline' => ['required', 'date'],
            'nature' => ['required', Rule::in(Assignment::NATURES)],
            'scope' => ['required', Rule::in(Assignment::SCOPES)],
            'venue' => ['required', 'string', 'max:200'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['string', Rule::exists('categories', 'name')->where('type', Category::TYPE_COMPETENCY)],
            'staff' => ['required', 'array', 'min:1'],
            'staff.*.user_id' => ['required', 'integer', 'exists:users,id'],
            'staff.*.role' => ['required', Rule::in(Assignment::ROLE_OPTIONS)],
        ]);

        $assigneeUsers = User::whereIn('id', collect($data['staff'])->pluck('user_id'))->get()->keyBy('id');

        foreach ($data['staff'] as $row) {
            $assignee = $assigneeUsers->get($row['user_id']);
            abort_unless($assignee && $assignee->status === User::STATUS_ACTIVE, 422, 'Selected staff must be active users.');
            abort_if($assignee->isDirector() || $assignee->isSuperAdmin(), 422, 'This account cannot be assigned as a staff assignee.');

            if ($user->isOfficeHead()) {
                abort_unless($assignee->office_id === $user->office_id, 403, 'Office Heads can only assign training to their own office staff.');
            }
        }

        $assignment = DB::transaction(function () use ($data, $user) {
            $assignment = Assignment::create([
                'assigned_by' => $user->id,
                'category_id' => Category::where('type', Category::TYPE_TRAINING)->where('name', $data['category'])->value('id'),
                'title' => trim($data['title']),
                'description' => trim($data['description']),
                'deadline' => $data['deadline'],
                'nature' => $data['nature'],
                'scope' => $data['scope'],
                'venue' => trim($data['venue']),
            ]);

            foreach (array_unique($data['skills'] ?? []) as $skill) {
                $categoryId = Category::where('type', Category::TYPE_COMPETENCY)->where('name', $skill)->value('id');
                if ($categoryId) {
                    AssignmentCompetency::firstOrCreate([
                        'assignment_id' => $assignment->id,
                        'category_id' => $categoryId,
                    ]);
                }
            }

            $seen = [];
            foreach ($data['staff'] as $row) {
                if (isset($seen[$row['user_id']])) {
                    continue;
                }
                $seen[$row['user_id']] = true;

                AssignmentAssignee::create([
                    'assignment_id' => $assignment->id,
                    'user_id' => $row['user_id'],
                    'role' => $row['role'],
                    'status' => AssignmentAssignee::STATUS_PENDING,
                ]);
            }

            return $assignment;
        });

        $assignment->load('assignees');
        $notifications->notifyAssignment($assignment, $assignment->assignees, $user);
        AuditService::record($user, 'assignment', 'Created assignment '.$assignment->title.'.');

        $message = $assignment->title.' assigned to '.$assignment->assignees->count().' staff.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'id' => $assignment->id]);
        }

        return back()->with('status', $message);
    }

    public function destroy(Request $request, Assignment $assignment): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isDirector()) {
            abort_unless($user->isOfficeHead() && $assignment->assigned_by === $user->id, 403, 'You can only delete assignments you created.');
        }

        $title = $assignment->title;
        $assignment->delete();

        AuditService::record($user, 'assignment-delete', 'Moved assignment '.$title.' to the recycle bin.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Assignment moved to the Recycle Bin.']);
        }

        return back()->with('status', 'Assignment moved to the Recycle Bin.');
    }

    public function markDone(Request $request, AssignmentAssignee $assignee): JsonResponse|RedirectResponse
    {
        $this->authorizeAssignee($request, $assignee);

        if ($assignee->status !== AssignmentAssignee::STATUS_PENDING) {
            return $this->errorResponse($request, 'Only pending assignments can be marked as done.');
        }

        $assignee->update([
            'status' => AssignmentAssignee::STATUS_AWAITING,
            'status_updated_at' => now(),
        ]);

        AuditService::record($request->user(), 'assignment-status', 'Marked assignment "'.$assignee->assignment?->title.'" as awaiting certificate.');

        return $this->successResponse($request, 'Assignment marked as done. Upload the certificate to complete it.');
    }

    public function cancel(Request $request, AssignmentAssignee $assignee): JsonResponse|RedirectResponse
    {
        $this->authorizeAssignee($request, $assignee);

        if (! in_array($assignee->status, [AssignmentAssignee::STATUS_PENDING, AssignmentAssignee::STATUS_AWAITING], true)) {
            return $this->errorResponse($request, 'This assignment can no longer be cancelled.');
        }

        $assignee->update([
            'status' => AssignmentAssignee::STATUS_CANCELLED,
            'status_updated_at' => now(),
        ]);

        AuditService::record($request->user(), 'assignment-status', 'Cancelled assignment "'.$assignee->assignment?->title.'".');

        return $this->successResponse($request, 'Assignment cancelled.');
    }

    public function uploadCertificate(Request $request, AssignmentAssignee $assignee, FileStorageService $files, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        $this->authorizeAssignee($request, $assignee);

        $status = $assignee->effectiveStatus();
        if (! in_array($status, [AssignmentAssignee::STATUS_AWAITING, AssignmentAssignee::STATUS_OVERDUE], true)) {
            return $this->errorResponse($request, 'Upload a certificate only after marking the assignment as done.');
        }

        $request->validate(FileStorageService::rules() + [
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $stored = $files->store($request->file('file'), 'uploads/certificates');

        DB::transaction(function () use ($assignee, $request, $stored, $notifications) {
            Certificate::create([
                'assignment_assignee_id' => $assignee->id,
                'file_name' => $stored['file_name'],
                'file_reference' => $stored['file_reference'],
                'file_size' => $stored['file_size'],
                'note' => $request->input('note'),
                'uploaded_at' => now(),
            ]);

            $assignee->update([
                'status' => AssignmentAssignee::STATUS_COMPLETED,
                'status_updated_at' => now(),
            ]);

            $notifications->notifyCertificateUploaded($assignee, $request->user());
        });

        AuditService::record($request->user(), 'certificate-upload', 'Uploaded certificate for assignment "'.$assignee->assignment?->title.'".');

        return $this->successResponse($request, 'Certificate uploaded. Assignment completed.');
    }

    private function authorizeAssignee(Request $request, AssignmentAssignee $assignee): void
    {
        abort_unless($assignee->user_id === $request->user()->id, 403, 'You can only update your own assignments.');
    }

    private function successResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }

    private function errorResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->withErrors(['assignment' => $message]);
    }

    private function assignmentRows(): array
    {
        return Assignment::with(['category', 'assignees.user.office', 'competencies'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Assignment $assignment) {
                $assignees = $assignment->assignees;
                $completed = $assignees->filter(fn (AssignmentAssignee $a) => $a->effectiveStatus() === AssignmentAssignee::STATUS_COMPLETED)->count();
                $total = $assignees->count();
                $cancelled = $assignees->filter(fn (AssignmentAssignee $a) => $a->status === AssignmentAssignee::STATUS_CANCELLED)->count();

                $offices = $assignees->map(fn (AssignmentAssignee $a) => $a->user?->office?->code ?? 'SDU')->unique()->values()->all();

                return [
                    'id' => $assignment->id,
                    'title' => $assignment->title,
                    'office' => $offices[0] ?? 'SDU',
                    'offices' => $offices ?: ['SDU'],
                    'status' => ($total > 0 && ($completed + $cancelled) >= $total) ? 'completed' : 'incomplete',
                    'completed' => $completed,
                    'total' => $total,
                    'assigned_date' => $assignment->created_at?->format('M j, Y'),
                    'due_date' => $assignment->deadline?->format('M j, Y'),
                    'notes' => $assignment->description,
                    'objectives' => $assignment->description,
                    'venue' => $assignment->venue,
                    'category' => $assignment->category?->name,
                    'nature' => $assignment->nature,
                    'scope' => $assignment->scope,
                    'required_skills' => $assignment->competencies->pluck('name')->implode(', ') ?: '—',
                    'staff' => $assignees->map(fn (AssignmentAssignee $a) => [
                        'id' => $a->id,
                        'user_id' => $a->user_id,
                        'name' => $a->user?->name,
                        'office' => $a->user?->office?->code,
                        'role' => $a->role,
                        'status' => $a->effectiveStatus(),
                    ])->values()->all(),
                ];
            })->all();
    }
}
