<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public const ACTION_LABELS = [
        'exported-report' => 'Exported Report',
        'removed-staff' => 'Removed Staff (Directory)',
        'account-approval' => 'Account Approved',
        'account-rejection' => 'Account Rejected',
        'account-removal' => 'Account Removed',
        'catalog-change' => 'Catalog Change',
        'assignment' => 'Assignment Created',
        'assignment-delete' => 'Assignment Deleted',
        'assignment-status' => 'Assignment Status',
        'evaluation' => 'Evaluation Recorded',
        'certificate-upload' => 'Certificate Uploaded',
        'training-record' => 'Training Record Saved',
        'training-delete' => 'Training Deleted',
        'partner-change' => 'Partner Updated',
        'notification' => 'Notification Sent',
        'profile-update' => 'Profile Updated',
        'password-change' => 'Password Changed',
        'registration' => 'Registration',
        'login' => 'Login',
        'logout' => 'Logout',
    ];

    public function director(Request $request): View
    {
        $displayName = $request->user()->name;
        $reports = $this->reportRows($request);
        $actionTypes = self::ACTION_LABELS;

        return view('unit-director.reports', compact('displayName', 'reports', 'actionTypes'));
    }

    public function officeHead(Request $request): View
    {
        $officeCode = $request->user()->officeCode;
        $displayName = $request->user()->name;
        $reports = $this->reportRows($request);
        $actionTypes = self::ACTION_LABELS;

        return view('office-head.reports', compact('officeCode', 'displayName', 'reports', 'actionTypes'));
    }

    public function staff(Request $request): View
    {
        $reports = $this->reportRows($request);
        $actionTypes = self::ACTION_LABELS;

        return view('staff.reports', compact('reports', 'actionTypes'));
    }

    public function export(Request $request, string $format = 'csv'): StreamedResponse|Response
    {
        $filter = $request->query('type', 'all');
        $rows = collect($this->reportRows($request))
            ->when($filter && $filter !== 'all', fn (Collection $items) => $items->where('type', $filter))
            ->values();

        $filenameBase = $this->roleSlug($request->user()).'-report-actions-'.now()->format('Ymd-His');
        $headers = ['Date', 'Time', 'Action', 'Details', 'Performed By', 'Generated At'];

        AuditService::record($request->user(), 'exported-report', 'Exported report action history ('.strtoupper($format).').');

        if ($format === 'xls') {
            $html = $this->excelHtml($headers, $rows->map(fn ($row) => [
                $row['date'], $row['time'], $row['action'], $row['details'], $row['performed_by'], now()->format('M j, Y g:i A'),
            ])->all());

            return response($html, 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filenameBase.'.xls"',
            ]);
        }

        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['date'], $row['time'], $row['action'], $row['details'], $row['performed_by'], now()->format('M j, Y g:i A'),
                ]);
            }

            fclose($handle);
        }, $filenameBase.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function print(Request $request): View
    {
        $filter = $request->query('type', 'all');
        $rows = collect($this->reportRows($request))
            ->when($filter && $filter !== 'all', fn (Collection $items) => $items->where('type', $filter))
            ->values();

        $user = $request->user();
        $roleLabel = match ($user->role) {
            User::ROLE_DIRECTOR => 'Unit Director',
            User::ROLE_OFFICE_HEAD => 'Office Head — '.$user->officeCode,
            default => 'Staff — '.$user->officeCode,
        };

        AuditService::record($user, 'exported-report', 'Printed report action history.');

        return view('reports.print', [
            'rows' => $rows,
            'user' => $user,
            'roleLabel' => $roleLabel,
            'generatedAt' => now()->format('F j, Y g:i A'),
            'filterLabel' => $filter === 'all' ? 'All Actions' : (self::ACTION_LABELS[$filter] ?? ucwords($filter)),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $type = $request->input('type', 'all');
        $query = $this->scopedActionQuery($request);

        if ($type && $type !== 'all') {
            $query->where('action_type', $type);
        }

        $count = $query->count();
        $query->delete();

        return response()->json(['message' => $count.' report record(s) moved to the recycle bin.', 'count' => $count]);
    }

    public function recycle(Request $request): JsonResponse
    {
        $items = $this->scopedActionQuery($request)
            ->onlyTrashed()
            ->with(['user.office'])
            ->orderByDesc('deleted_at')
            ->get()
            ->map(function (ActionHistory $history) {
                $row = $this->row($history);
                $row['deleted_at'] = $history->deleted_at?->format('M j, Y g:i A');

                return $row;
            })->values();

        return response()->json(['items' => $items]);
    }

    public function restore(Request $request, int $id): JsonResponse
    {
        $history = $this->scopedActionQuery($request)->onlyTrashed()->findOrFail($id);
        $history->restore();

        return response()->json(['message' => 'Record restored.']);
    }

    public function destroyTrashed(Request $request, int $id): JsonResponse
    {
        $history = $this->scopedActionQuery($request)->onlyTrashed()->findOrFail($id);
        $history->forceDelete();

        return response()->json(['message' => 'Record permanently deleted.']);
    }

    public function emptyRecycle(Request $request): JsonResponse
    {
        $query = $this->scopedActionQuery($request)->onlyTrashed();
        $count = $query->count();
        $query->forceDelete();

        return response()->json(['message' => $count.' record(s) permanently deleted.']);
    }

    private function scopedActionQuery(Request $request): Builder
    {
        $query = ActionHistory::query();
        $user = $request->user();

        if ($user->isOfficeHead()) {
            $officeUserIds = User::where('office_id', $user->office_id)->pluck('id');
            $query->whereIn('user_id', $officeUserIds);
        } elseif (! $user->isDirector()) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    private function reportRows(Request $request): array
    {
        return $this->scopedActionQuery($request)
            ->with(['user.office'])
            ->orderByDesc('created_at')
            ->limit(300)
            ->get()
            ->map(fn (ActionHistory $history) => $this->row($history))
            ->all();
    }

    private function row(ActionHistory $history): array
    {
        $actor = $history->user;
        $roleLabel = match ($actor?->role) {
            User::ROLE_DIRECTOR => 'Unit Director',
            User::ROLE_OFFICE_HEAD => 'Office Head',
            default => 'Staff',
        };
        $performedBy = $actor ? $actor->name.' ('.$roleLabel.', '.($actor->office?->code ?? 'SDU').')' : 'System';

        return [
            'id' => $history->id,
            'date' => $history->created_at?->format('M j, Y'),
            'time' => $history->created_at?->format('g:i A'),
            'action' => self::ACTION_LABELS[$history->action_type] ?? ucwords(str_replace('-', ' ', $history->action_type)),
            'type' => $history->action_type,
            'details' => $history->summary,
            'performed_by' => $performedBy,
            'created_at' => $history->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function roleSlug(User $user): string
    {
        return match ($user->role) {
            User::ROLE_DIRECTOR => 'unit-director',
            User::ROLE_OFFICE_HEAD => 'office-head',
            default => 'staff',
        };
    }

    private function excelHtml(array $headers, array $rows): string
    {
        $e = fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $thead = '<tr>'.implode('', array_map(fn ($header) => '<th>'.$e($header).'</th>', $headers)).'</tr>';
        $tbody = implode('', array_map(function ($row) use ($e) {
            return '<tr>'.implode('', array_map(fn ($cell) => '<td>'.$e($cell).'</td>', $row)).'</tr>';
        }, $rows));

        return '<html xmlns:x="urn:schemas-microsoft-com:office:excel"><head><meta charset="utf-8"></head><body>'
            .'<table border="1"><thead>'.$thead.'</thead><tbody>'.$tbody.'</tbody></table>'
            .'</body></html>';
    }
}
