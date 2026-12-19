<?php

namespace App\Http\Controllers;

use App\Models\TrainingEvaluation;
use App\Models\TrainingRecord;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function directorIndex(): View
    {
        $evaluations = $this->conductedRows();
        $offices = collect($evaluations)->pluck('office')->unique()->sort()->values();
        $statusOptions = ['evaluated' => 'Evaluated', 'pending' => 'Pending'];

        return view('unit-director.evaluations', compact('evaluations', 'offices', 'statusOptions'));
    }

    public function officeHeadIndex(Request $request): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $evaluations = $this->conductedRows($user->office_id);

        return view('office-head.evaluations', compact('evaluations', 'officeCode'));
    }

    public function staffIndex(Request $request): View
    {
        $user = $request->user();
        $evaluations = $this->conductedRows(null, $user->id);

        return view('staff.my-evaluations', compact('evaluations'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'training_record_id' => ['required', 'integer', 'exists:training_records,id'],
            'participants_responded' => ['required', 'integer', 'min:0'],
            'feedback_summary' => ['required', 'string', 'max:3000'],
            'role_feedback' => ['nullable', 'string', 'max:2000'],
            'overall_rating' => ['nullable', 'integer', Rule::in(array_keys(TrainingEvaluation::RATINGS))],
        ]);

        $record = TrainingRecord::with('user')->findOrFail($data['training_record_id']);
        abort_unless($record->record_type === 'Conducted', 422, 'Only Conducted trainings can be evaluated.');

        if ($user->isOfficeHead()) {
            abort_unless($record->user?->office_id === $user->office_id, 403, 'Office Heads can only evaluate trainings in their own office.');
        } elseif (! $user->isDirector()) {
            abort(403, 'You are not allowed to record evaluations.');
        }

        $evaluation = TrainingEvaluation::updateOrCreate(
            ['training_record_id' => $record->id],
            [
                'recorded_by' => $user->id,
                'participants_responded' => $data['participants_responded'],
                'feedback_summary' => $data['feedback_summary'],
                'role_feedback' => $data['role_feedback'] ?? null,
                'overall_rating' => $data['overall_rating'] ?? null,
            ]
        );

        AuditService::record($user, 'evaluation', 'Recorded evaluation for '.$record->title.'.');

        $message = 'Evaluation saved for '.$record->title.'.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'id' => $evaluation->id]);
        }

        return back()->with('status', $message);
    }

    private function conductedRows(?int $officeId = null, ?int $userId = null): array
    {
        return TrainingRecord::with(['user.office', 'evaluation'])
            ->where('record_type', 'Conducted')
            ->when($officeId, fn ($q) => $q->whereHas('user', fn ($inner) => $inner->where('office_id', $officeId)))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->orderByDesc('start_date')
            ->get()
            ->map(function (TrainingRecord $record) {
                $evaluation = $record->evaluation;

                return [
                    'id' => $record->id,
                    'title' => $record->title,
                    'office' => $record->user?->office?->code ?? 'SDU',
                    'date' => $record->start_date?->format('M j, Y'),
                    'participants' => $evaluation ? (string) $evaluation->participants_responded : '',
                    'feedback' => $evaluation?->feedback_summary ?? '',
                    'role_feedback' => $evaluation?->role_feedback ?? '',
                    'rating' => $evaluation?->overall_rating ? (string) $evaluation->overall_rating : '',
                    'rating_label' => $evaluation?->ratingLabel(),
                ];
            })->all();
    }
}
