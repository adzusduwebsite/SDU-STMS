<?php

namespace App\Http\Controllers;

use App\Models\AssignmentAssignee;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\TrainingRecord;
use App\Models\TrainingRecordRole;
use App\Models\TrainingRecordTag;
use App\Models\User;
use App\Services\AuditService;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrainingRecordController extends Controller
{
    public function directorIndex(Request $request): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode ?: 'SDU';
        $displayName = $user->name;

        $trainings = $this->trainingRows($user);

        $trainingRoles = TrainingRecord::ROLES;
        $trainingCategories = $this->categoryNames(Category::TYPE_TRAINING);
        $trainingCompetencies = $this->categoryNames(Category::TYPE_COMPETENCY);
        $trainingKnowledgeAreas = $this->categoryNames(Category::TYPE_KNOWLEDGE);
        $uploadedFiles = $this->uploadedFiles($user);

        return view('unit-director.trainings', compact(
            'officeCode',
            'displayName',
            'trainings',
            'trainingRoles',
            'trainingCategories',
            'trainingCompetencies',
            'trainingKnowledgeAreas',
            'uploadedFiles',
        ));
    }

    public function officeHeadIndex(Request $request): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode ?: 'ACCA';
        $displayName = $user->name;

        $trainings = $this->trainingRows($user);

        $trainingRoles = TrainingRecord::ROLES;
        $trainingCategories = $this->categoryNames(Category::TYPE_TRAINING);
        $trainingCompetencies = $this->categoryNames(Category::TYPE_COMPETENCY);
        $trainingKnowledgeAreas = $this->categoryNames(Category::TYPE_KNOWLEDGE);

        $assignees = AssignmentAssignee::with(['assignment.category', 'certificate'])
            ->where('user_id', $user->id)
            ->whereHas('assignment')
            ->orderByDesc('created_at')
            ->get();

        $assignedToMe = $assignees->map(fn (AssignmentAssignee $a) => $this->assigneeRow($a))->values()->all();
        $activeAssignedToMe = array_values(array_filter($assignedToMe, fn ($row) => ! in_array($row['status_key'], ['completed', 'cancelled'], true)));
        $completedAssignedToMe = array_values(array_filter($assignedToMe, fn ($row) => $row['status_key'] === 'completed'));

        $officeStaff = User::with('office')
            ->where('office_id', $user->office_id)
            ->where('role', User::ROLE_STAFF)
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $staffMembers = $officeStaff->map(fn (User $staff) => [
            'id' => $staff->id,
            'name' => $staff->name,
            'office' => $officeCode,
        ])->values()->all();

        $assignedByMe = AssignmentAssignee::with(['assignment.category', 'user.office', 'certificate'])
            ->whereHas('assignment', fn ($q) => $q->where('assigned_by', $user->id))
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (AssignmentAssignee $a) => $this->assignedStaffRow($a))
            ->values()->all();

        $uploadedFiles = $this->uploadedFiles($user);
        $assignmentRoles = TrainingRecord::ROLES;

        return view('office-head.trainings', compact(
            'officeCode',
            'displayName',
            'trainings',
            'trainingRoles',
            'trainingCategories',
            'trainingCompetencies',
            'trainingKnowledgeAreas',
            'activeAssignedToMe',
            'completedAssignedToMe',
            'staffMembers',
            'assignedByMe',
            'uploadedFiles',
            'assignmentRoles',
        ));
    }

    public function staffIndex(Request $request): View
    {
        $user = $request->user();
        $trainings = $this->trainingRows($user);
        $trainingRoles = TrainingRecord::ROLES;
        $trainingCategories = $this->categoryNames(Category::TYPE_TRAINING);
        $trainingCompetencies = $this->categoryNames(Category::TYPE_COMPETENCY);
        $trainingKnowledgeAreas = $this->categoryNames(Category::TYPE_KNOWLEDGE);

        $assignees = AssignmentAssignee::with(['assignment.category', 'certificate'])
            ->where('user_id', $user->id)
            ->whereHas('assignment')
            ->orderByDesc('created_at')
            ->get();

        $assignedToMe = $assignees->map(fn (AssignmentAssignee $a) => $this->assigneeRow($a))->values()->all();
        $activeAssignedToMe = array_values(array_filter($assignedToMe, fn ($row) => ! in_array($row['status_key'], ['completed', 'cancelled'], true)));
        $completedAssignedToMe = array_values(array_filter($assignedToMe, fn ($row) => $row['status_key'] === 'completed'));
        $uploadedFiles = $this->uploadedFiles($user);
        $trainingPreview = $trainings[0] ?? null;

        return view('staff.my-trainings', compact(
            'trainings',
            'trainingPreview',
            'trainingRoles',
            'trainingCategories',
            'trainingCompetencies',
            'trainingKnowledgeAreas',
            'activeAssignedToMe',
            'completedAssignedToMe',
            'uploadedFiles',
        ));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateTraining($request);

        $record = DB::transaction(function () use ($request, $validated) {
            $record = TrainingRecord::create([
                'user_id' => $request->user()->id,
                'category_id' => $this->categoryId(Category::TYPE_TRAINING, $validated['trainingCategory']),
                'title' => $validated['trainingName'],
                'venue' => $validated['trainingVenue'],
                'start_date' => $validated['trainingStartDate'],
                'end_date' => $validated['trainingEndDate'],
                'nature' => $validated['trainingNature'],
                'scope' => $validated['trainingScope'],
                'record_type' => $validated['trainingRecordType'],
                'description' => $validated['trainingDescription'] ?? null,
            ]);

            $this->syncRelations($record, $request, $validated);

            return $record;
        });

        AuditService::record($request->user(), 'training-record', 'Recorded training '.$record->title.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Training saved to your records.', 'id' => $record->id]);
        }

        return back()->with('status', 'Training saved to your records.');
    }

    public function update(Request $request, TrainingRecord $trainingRecord): JsonResponse|RedirectResponse
    {
        $this->authorizeOwn($request, $trainingRecord);
        $validated = $this->validateTraining($request, $trainingRecord->id);

        DB::transaction(function () use ($request, $validated, $trainingRecord) {
            $trainingRecord->update([
                'category_id' => $this->categoryId(Category::TYPE_TRAINING, $validated['trainingCategory']),
                'title' => $validated['trainingName'],
                'venue' => $validated['trainingVenue'],
                'start_date' => $validated['trainingStartDate'],
                'end_date' => $validated['trainingEndDate'],
                'nature' => $validated['trainingNature'],
                'scope' => $validated['trainingScope'],
                'record_type' => $validated['trainingRecordType'],
                'description' => $validated['trainingDescription'] ?? null,
            ]);

            $trainingRecord->roles()->delete();
            TrainingRecordTag::where('training_record_id', $trainingRecord->id)->delete();
            $this->syncRelations($trainingRecord, $request, $validated);
        });

        AuditService::record($request->user(), 'training-record', 'Updated training '.$trainingRecord->title.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Training record updated.', 'id' => $trainingRecord->id]);
        }

        return back()->with('status', 'Training record updated.');
    }

    public function destroy(Request $request, TrainingRecord $trainingRecord): JsonResponse|RedirectResponse
    {
        $this->authorizeOwn($request, $trainingRecord);
        $title = $trainingRecord->title;
        $trainingRecord->delete();

        AuditService::record($request->user(), 'training-delete', 'Deleted training record '.$title.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Training record deleted.']);
        }

        return back()->with('status', 'Training record deleted.');
    }

    public function uploadCertificate(Request $request, TrainingRecord $trainingRecord, FileStorageService $files): JsonResponse|RedirectResponse
    {
        $this->authorizeOwn($request, $trainingRecord);

        $request->validate(FileStorageService::rules() + [
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $stored = $files->store($request->file('file'), 'uploads/certificates');

        Certificate::create([
            'training_record_id' => $trainingRecord->id,
            'file_name' => $stored['file_name'],
            'file_reference' => $stored['file_reference'],
            'file_size' => $stored['file_size'],
            'note' => $request->input('note'),
            'uploaded_at' => now(),
        ]);

        AuditService::record($request->user(), 'certificate-upload', 'Uploaded certificate for '.$trainingRecord->title.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Certificate uploaded successfully.']);
        }

        return back()->with('status', 'Certificate uploaded successfully.');
    }

    private function validateTraining(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'trainingName' => ['required', 'string', 'max:200'],
            'trainingVenue' => ['required', 'string', 'max:200'],
            'trainingStartDate' => ['required', 'date'],
            'trainingEndDate' => ['required', 'date', 'after_or_equal:trainingStartDate'],
            'trainingNature' => ['required', Rule::in(TrainingRecord::NATURES)],
            'trainingScope' => ['required', Rule::in(TrainingRecord::SCOPES)],
            'trainingCategory' => ['required', 'string', Rule::exists('categories', 'name')->where('type', Category::TYPE_TRAINING)],
            'trainingRecordType' => ['required', Rule::in(TrainingRecord::RECORD_TYPES)],
            'trainingDescription' => ['nullable', 'string', 'max:2000'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [Rule::in(TrainingRecord::ROLES)],
            'competencies' => ['nullable', 'array'],
            'competencies.*' => ['string', Rule::exists('categories', 'name')->where('type', Category::TYPE_COMPETENCY)],
            'knowledge' => ['nullable', 'array'],
            'knowledge.*' => ['string', Rule::exists('categories', 'name')->where('type', Category::TYPE_KNOWLEDGE)],
        ]);

        $duplicateQuery = TrainingRecord::where('user_id', $request->user()->id)
            ->where('title', $validated['trainingName'])
            ->whereDate('start_date', $validated['trainingStartDate'])
            ->whereDate('end_date', $validated['trainingEndDate']);

        if ($ignoreId) {
            $duplicateQuery->where('id', '!=', $ignoreId);
        }

        if ($duplicateQuery->exists()) {
            throw ValidationException::withMessages([
                'trainingName' => 'A duplicate training with the same title and dates already exists.',
            ]);
        }

        return $validated;
    }

    private function syncRelations(TrainingRecord $record, Request $request, array $validated): void
    {
        foreach (array_unique($validated['roles']) as $role) {
            TrainingRecordRole::create([
                'training_record_id' => $record->id,
                'role' => $role,
            ]);
        }

        $tagNames = array_merge($validated['competencies'] ?? [], $validated['knowledge'] ?? []);
        $tagTypes = [
            Category::TYPE_COMPETENCY => $validated['competencies'] ?? [],
            Category::TYPE_KNOWLEDGE => $validated['knowledge'] ?? [],
        ];

        foreach ($tagTypes as $type => $names) {
            foreach (array_unique($names) as $name) {
                $categoryId = $this->categoryId($type, $name);
                TrainingRecordTag::firstOrCreate([
                    'training_record_id' => $record->id,
                    'category_id' => $categoryId,
                ]);
            }
        }
    }

    private function categoryId(string $type, string $name): int
    {
        return Category::firstOrCreate(
            ['type' => $type, 'name' => $name],
            ['is_active' => true]
        )->id;
    }

    private function categoryNames(string $type): array
    {
        return Category::ofType($type)->where('is_active', true)->orderBy('name')->pluck('name')->all();
    }

    private function authorizeOwn(Request $request, TrainingRecord $record): void
    {
        abort_unless($record->user_id === $request->user()->id, 403, 'You can only manage your own training records.');
    }

    private function trainingRows(User $user): array
    {
        return TrainingRecord::with(['category', 'roles', 'certificates'])
            ->where('user_id', $user->id)
            ->orderByDesc('start_date')
            ->get()
            ->map(function (TrainingRecord $record) {
                $start = $record->start_date?->format('M j, Y');
                $end = $record->end_date?->format('M j, Y');
                $date = $start && $end && $start !== $end ? $start.' - '.$end : ($start ?: $end);
                $certificates = $record->certificates;

                return [
                    'id' => $record->id,
                    'title' => $record->title,
                    'date' => $date,
                    'start_date' => $start,
                    'end_date' => $end,
                    'role' => $record->roles->pluck('role')->implode(', '),
                    'type' => $record->record_type,
                    'category' => $record->category?->name,
                    'venue' => $record->venue,
                    'nature' => $record->nature,
                    'scope' => $record->scope,
                    'status' => 'Completed',
                    'description' => $record->description ?? '',
                    'record_created' => $record->created_at?->format('M j, Y'),
                    'files_summary' => $this->filesSummary($certificates),
                    'files' => $certificates->map(fn (Certificate $certificate) => [
                        'name' => $certificate->file_name,
                        'url' => $certificate->url(),
                        'type' => $this->fileTypeLabel($certificate->file_name),
                    ])->all(),
                ];
            })->all();
    }

    private function filesSummary($certificates): string
    {
        $count = $certificates->count();
        if ($count === 0) {
            return 'No files';
        }

        $types = $certificates->groupBy(function (Certificate $certificate) {
            $ext = strtolower(pathinfo($certificate->file_name, PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg'], true)) {
                return 'Image';
            }

            return in_array($ext, ['doc', 'docx'], true) ? 'Document' : 'PDF';
        })->map->count()->map(fn ($count, $label) => $count.' '.$label)->values()->implode(', ');

        return $count.' '.($count === 1 ? 'file' : 'files').' ('.$types.')';
    }

    private function fileTypeLabel(string $name): string
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return match ($ext) {
            'pdf' => 'PDF Document',
            'doc', 'docx' => 'Word Document',
            'png', 'jpg', 'jpeg' => 'Image',
            default => 'File',
        };
    }

    private function assigneeRow(AssignmentAssignee $assignee): array
    {
        $status = $assignee->effectiveStatus();
        $assignment = $assignee->assignment;
        $deadline = $assignment?->deadline?->format('M j, Y');

        return [
            'id' => $assignee->id,
            'assignment_id' => $assignee->assignment_id,
            'title' => $assignment?->title,
            'venue' => $assignment?->venue,
            'category' => $assignment?->category?->name,
            'role' => $assignee->role,
            'start_date' => $deadline,
            'end_date' => $deadline,
            'description' => $assignment?->description,
            'status_key' => $status,
            'status_label' => ucwords(str_replace('_', ' ', $status)),
            'certificate' => $assignee->certificate ? [
                'name' => $assignee->certificate->file_name,
                'url' => $assignee->certificate->url(),
            ] : null,
            'can_mark_done' => $status === AssignmentAssignee::STATUS_PENDING,
            'can_cancel' => in_array($status, [AssignmentAssignee::STATUS_PENDING, AssignmentAssignee::STATUS_AWAITING, AssignmentAssignee::STATUS_OVERDUE], true),
            'can_upload' => in_array($status, [AssignmentAssignee::STATUS_AWAITING, AssignmentAssignee::STATUS_OVERDUE], true),
        ];
    }

    private function assignedStaffRow(AssignmentAssignee $assignee): array
    {
        $status = $assignee->effectiveStatus();
        $assignment = $assignee->assignment;

        return [
            'id' => $assignee->id,
            'assignment_id' => $assignee->assignment_id,
            'staff_name' => $assignee->user?->name,
            'office' => $assignee->user?->office?->code,
            'title' => $assignment?->title,
            'role' => $assignee->role,
            'start_date' => $assignment?->deadline?->format('M j, Y'),
            'end_date' => $assignment?->deadline?->format('M j, Y'),
            'status_key' => $status,
            'status_label' => ucwords(str_replace('_', ' ', $status)),
        ];
    }

    private function uploadedFiles(User $user): array
    {
        $recordCerts = Certificate::with('trainingRecord')
            ->whereHas('trainingRecord', fn ($q) => $q->where('user_id', $user->id))
            ->get()
            ->map(fn (Certificate $certificate) => [
                'name' => $certificate->file_name,
                'type' => $this->fileTypeLabel($certificate->file_name),
                'url' => $certificate->url(),
                'source' => $certificate->trainingRecord?->title,
                'uploaded_at' => $certificate->uploaded_at?->format('M j, Y'),
            ]);

        $assignmentCerts = Certificate::with('assignee.assignment')
            ->whereHas('assignee', fn ($q) => $q->where('user_id', $user->id))
            ->get()
            ->map(fn (Certificate $certificate) => [
                'name' => $certificate->file_name,
                'type' => $this->fileTypeLabel($certificate->file_name),
                'url' => $certificate->url(),
                'source' => $certificate->assignee?->assignment?->title,
                'uploaded_at' => $certificate->uploaded_at?->format('M j, Y'),
            ]);

        return $recordCerts->concat($assignmentCerts)->values()->all();
    }
}
