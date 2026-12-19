<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\Category;
use App\Models\Office;
use App\Models\PartnerInstitution;
use App\Models\TrainingRecord;
use App\Models\User;
use App\Services\CompetencyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public const OFFICE_COLORS = [
        'SDU' => '#4318FF',
        'ACCA' => '#F59E0B',
        'ACES' => '#10B981',
        'ACLG' => '#EF4444',
        'APC' => '#06B6D4',
        'CCES' => '#8B5CF6',
        'ALTEC' => '#F97316',
    ];

    public const PALETTE = ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#EC4899', '#06B6D4', '#F97316', '#64748B', '#14B8A6'];

    public function director(Request $request): View
    {
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $pendingAccounts = User::with('office')
            ->where('status', User::STATUS_PENDING)
            ->orderBy('created_at')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'office' => $user->office?->code ?? 'SDU',
            ])->all();

        $upcomingAssignees = AssignmentAssignee::with(['assignment.category', 'user.office'])
            ->whereNotIn('status', [AssignmentAssignee::STATUS_COMPLETED, AssignmentAssignee::STATUS_CANCELLED])
            ->whereHas('assignment', fn ($q) => $q->whereBetween('deadline', [today(), today()->addDays(30)]))
            ->orderBy(
                Assignment::select('deadline')
                    ->whereColumn('assignments.id', 'assignment_assignees.assignment_id')
            )
            ->get();

        $upcomingTrainings = $upcomingAssignees->map(fn (AssignmentAssignee $assignee) => [
            'staff' => $assignee->user?->name,
            'training' => $assignee->assignment?->title,
            'office' => $assignee->user?->office?->code ?? 'SDU',
            'role' => $assignee->role,
            'category' => $assignee->assignment?->category?->name,
            'date' => $assignee->assignment?->deadline?->format('M j, Y'),
        ])->values()->all();

        $expiringAgreements = PartnerInstitution::with('leadOffice')
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [today(), today()->addDays(60)])
            ->orderBy('expiry_date')
            ->get()
            ->map(fn (PartnerInstitution $partner) => [
                'partner' => $partner->name,
                'office' => $partner->leadOffice?->code ?? 'SDU',
                'expires' => $partner->expiry_date?->format('M j, Y'),
            ])->all();

        $activeUsers = User::with(['office', 'trainingRecords.roles'])
            ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
            ->where('status', User::STATUS_ACTIVE)
            ->get();

        $staffDirectory = $activeUsers->map(function (User $user) {
            $roleCounts = ['Participant' => 0, 'Facilitator' => 0, 'Organizer' => 0, 'Speaker' => 0];

            foreach ($user->trainingRecords as $record) {
                foreach ($record->roles as $roleRow) {
                    $role = $roleRow->role;
                    if ($role === 'Host/Emcee' || $role === 'Documenter') {
                        continue;
                    }
                    if (isset($roleCounts[$role])) {
                        $roleCounts[$role]++;
                    }
                }
            }

            return [
                'name' => $user->name,
                'office' => $user->office?->code ?? 'SDU',
                'facilitated' => $roleCounts['Facilitator'],
                'participated' => $roleCounts['Participant'],
                'organize' => $roleCounts['Organizer'],
                'speaker' => $roleCounts['Speaker'],
                'total' => array_sum($roleCounts),
            ];
        })->sortBy('name')->values()->all();

        $officeStaffCounts = collect($staffDirectory)->countBy('office');

        $officeCodes = ['ACCA', 'ACES', 'ACLG', 'APC', 'CCES', 'ALTEC'];
        $officeRecords = [];
        foreach ($officeCodes as $index => $code) {
            $office = Office::where('code', $code)->first();
            $officeTrainings = $office
                ? TrainingRecord::whereHas('user', fn ($q) => $q->where('office_id', $office->id))->count()
                : 0;
            $officePending = $office
                ? User::where('office_id', $office->id)->where('status', User::STATUS_PENDING)->count()
                : 0;

            $officeRecords[] = [
                'code' => $code,
                'logo' => 'images/offices/'.$code.' Logo.png',
                'trainings' => $officeTrainings,
                'pending' => $officePending,
                'color' => self::PALETTE[$index % count(self::PALETTE)],
            ];
        }

        $sduOffice = Office::where('code', 'SDU')->first();
        $sduRecord = [
            'code' => 'SDU',
            'logo' => 'images/offices/SDU Logo.png',
            'trainings' => $sduOffice
                ? TrainingRecord::whereHas('user', fn ($q) => $q->where('office_id', $sduOffice->id))->count()
                : 0,
            'pending' => $sduOffice
                ? User::where('office_id', $sduOffice->id)->where('status', User::STATUS_PENDING)->count()
                : 0,
            'color' => '#4318FF',
        ];

        $staffGroups = [
            [
                'key' => 'total',
                'label' => 'Total Staff',
                'code' => 'TOTAL',
                'icon' => 'users',
                'logo' => null,
                'color' => '#1A237E',
                'staff' => count($staffDirectory),
                'trainings' => $sduRecord['trainings'] + array_sum(array_column($officeRecords, 'trainings')),
                'pending' => $sduRecord['pending'] + array_sum(array_column($officeRecords, 'pending')),
            ],
            [
                'key' => 'SDU',
                'label' => 'SDU Staff',
                'code' => 'SDU',
                'icon' => null,
                'logo' => $sduRecord['logo'],
                'color' => $sduRecord['color'],
                'staff' => $officeStaffCounts->get('SDU', 0),
                'trainings' => $sduRecord['trainings'],
                'pending' => $sduRecord['pending'],
            ],
        ];

        foreach ($officeRecords as $officeRecord) {
            $staffGroups[] = [
                'key' => $officeRecord['code'],
                'label' => $officeRecord['code'].' Staff',
                'code' => $officeRecord['code'],
                'icon' => null,
                'logo' => $officeRecord['logo'],
                'color' => $officeRecord['color'],
                'staff' => $officeStaffCounts->get($officeRecord['code'], 0),
                'trainings' => $officeRecord['trainings'],
                'pending' => $officeRecord['pending'],
            ];
        }

        $officeColors = self::OFFICE_COLORS;
        $officeTextColors = array_map(fn ($hex) => self::contrastTextColor($hex), $officeColors);

        foreach ($staffGroups as &$staffGroup) {
            $staffGroup['logo_url'] = ($staffGroup['logo'] && file_exists(public_path($staffGroup['logo'])))
                ? asset($staffGroup['logo'])
                : null;
        }
        unset($staffGroup);

        $groupLabels = collect($staffGroups)->pluck('label', 'key');

        $totalStaffScope = max(1, $activeUsers->count());
        $coverage = Category::ofType(Category::TYPE_TRAINING)
            ->orderBy('name')
            ->get()
            ->values()
            ->map(function (Category $category, int $index) use ($activeUsers, $totalStaffScope) {
                $covered = TrainingRecord::where('category_id', $category->id)
                    ->whereIn('user_id', $activeUsers->pluck('id'))
                    ->distinct('user_id')
                    ->count('user_id');

                return [
                    'name' => $category->name,
                    'covered' => $covered,
                    'total' => $totalStaffScope,
                    'color' => self::PALETTE[$index % count(self::PALETTE)],
                    'percent' => (int) round($covered / $totalStaffScope * 100),
                ];
            })->all();

        $roleCounts = ['Participant' => 0, 'Facilitator' => 0, 'Organizer' => 0, 'Speaker' => 0];
        foreach (TrainingRecord::with('roles')->get() as $record) {
            foreach ($record->roles as $roleRow) {
                if (isset($roleCounts[$roleRow->role])) {
                    $roleCounts[$roleRow->role]++;
                }
            }
        }

        $roleColors = ['Participant' => '#3B82F6', 'Facilitator' => '#10B981', 'Organizer' => '#F59E0B', 'Speaker' => '#8B5CF6'];
        $roleTotal = max(1, array_sum($roleCounts));
        $roleBreakdown = [];
        foreach ($roleCounts as $label => $count) {
            $roleBreakdown[] = [
                'label' => $label,
                'count' => $count,
                'color' => $roleColors[$label],
                'percent' => number_format($count / $roleTotal * 100, 1).'%',
                'width' => round($count / $roleTotal * 100, 1),
            ];
        }

        $pendingCount = count($pendingAccounts);
        $agreementCount = count($expiringAgreements);

        $alerts = [[
            'id' => 'pendingAlert',
            'level' => 'danger',
            'icon' => 'user-check',
            'modal' => 'requestsModal',
            'title' => $pendingCount.' account '.($pendingCount === 1 ? 'request' : 'requests').' waiting',
            'text' => 'New staff registrations need a director decision.',
        ]];

        if ($agreementCount > 0) {
            $alerts[] = [
                'id' => 'agreementAlert',
                'level' => 'warning',
                'icon' => 'file-clock',
                'modal' => null,
                'title' => $agreementCount.' agreement'.($agreementCount === 1 ? '' : 's').' expiring soon',
                'text' => 'Review partner agreements expiring within the next 60 days.',
            ];
        }

        $summaryCards = [
            [
                'prefix' => 'Pending',
                'label' => 'Accounts',
                'sub' => 'Awaiting your approval',
                'sub_color' => '#F59E0B',
                'icon' => 'user-check',
                'color' => '#3B82F6',
                'count' => $pendingCount,
                'modal' => 'requestsModal',
                'count_id' => 'countAccounts',
            ],
            [
                'prefix' => 'Upcoming',
                'label' => 'Trainings',
                'sub' => 'Next 30 days',
                'sub_color' => '#3B82F6',
                'icon' => 'calendar-check',
                'color' => '#06B6D4',
                'count' => count($upcomingTrainings),
                'modal' => 'trainingsModal',
                'count_id' => 'countTrainings',
            ],
            [
                'prefix' => 'Agreements',
                'label' => 'Expiring Soon',
                'sub' => 'Within the next 60 days',
                'sub_color' => '#EF4444',
                'icon' => 'file-clock',
                'color' => '#F59E0B',
                'count' => $agreementCount,
                'modal' => null,
                'url' => route('unit-director.partners'),
                'count_id' => 'countExpiringAgreements',
            ],
        ];

        $filterClass = 'h-9 rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-bold text-[#1B2559] shadow-sm '
            .'focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20';

        return view('unit-director.dashboard', compact(
            'academicYears',
            'pendingAccounts',
            'upcomingTrainings',
            'expiringAgreements',
            'staffDirectory',
            'officeRecords',
            'sduRecord',
            'staffGroups',
            'officeColors',
            'officeTextColors',
            'groupLabels',
            'coverage',
            'roleBreakdown',
            'pendingCount',
            'agreementCount',
            'alerts',
            'summaryCards',
            'filterClass',
        ) + ['staffRecords' => $staffDirectory]);
    }

    public function officeHead(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $office = $officeCode;
        $displayName = $user->name;
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $officeColors = self::OFFICE_COLORS;
        $officeTextColors = array_map(fn ($hex) => self::contrastTextColor($hex), $officeColors);
        $filterClass = 'h-9 rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-bold text-[#1B2559] shadow-sm '
            .'focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20';

        $pendingAccounts = User::where('office_id', $user->office_id)
            ->where('status', User::STATUS_PENDING)
            ->get()
            ->map(fn (User $account) => [
                'name' => $account->name,
                'email' => $account->email,
                'requested_office' => $officeCode,
            ])->all();

        $officeUsers = User::with('office')
            ->where('office_id', $user->office_id)
            ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
            ->where('status', User::STATUS_ACTIVE)
            ->get();

        $profiles = $competencyService->staffProfiles($officeUsers);

        $staffRecords = $profiles->map(fn ($profile) => [
            'name' => $profile['name'],
            'total' => $profile['total'],
            'facilitated' => $profile['facilitated'],
            'participated' => $profile['participated'],
            'organize' => $profile['organized'],
            'speaker' => $profile['speaker'],
        ])->sortBy('name')->values()->all();

        $upcomingAssignees = AssignmentAssignee::with(['assignment.category', 'user.office'])
            ->whereIn('user_id', $officeUsers->pluck('id'))
            ->whereNotIn('status', [AssignmentAssignee::STATUS_COMPLETED, AssignmentAssignee::STATUS_CANCELLED])
            ->whereHas('assignment', fn ($q) => $q->whereBetween('deadline', [today(), today()->addDays(60)]))
            ->get();

        $upcomingTrainings = $upcomingAssignees->map(fn (AssignmentAssignee $assignee) => [
            'name' => $assignee->user?->name,
            'training' => $assignee->assignment?->title,
            'office' => $officeCode,
            'role' => $assignee->role,
            'category' => $assignee->assignment?->category?->name,
            'date' => $assignee->assignment?->deadline?->format('M j, Y'),
        ])->values()->all();

        $officeTrainingRecords = TrainingRecord::whereIn('user_id', $officeUsers->pluck('id'))->with('roles')->get();

        $roleCounts = ['Participant' => 0, 'Facilitator' => 0, 'Organizer' => 0, 'Speaker' => 0];
        foreach ($officeTrainingRecords as $record) {
            foreach ($record->roles as $roleRow) {
                if (isset($roleCounts[$roleRow->role])) {
                    $roleCounts[$roleRow->role]++;
                }
            }
        }

        $roleTotal = max(1, array_sum($roleCounts));
        $roleColors = ['Participant' => '#3B82F6', 'Facilitator' => '#10B981', 'Organizer' => '#F59E0B', 'Speaker' => '#8B5CF6'];
        $roleBreakdown = [];
        foreach ($roleCounts as $label => $count) {
            $roleBreakdown[] = [
                'label' => $label,
                'color' => $roleColors[$label],
                'count' => $count,
                'percent' => number_format($count / $roleTotal * 100, 1).'%',
                'width' => round($count / $roleTotal * 100, 1),
            ];
        }

        $totalScope = max(1, $officeUsers->count());
        $coverage = Category::ofType(Category::TYPE_TRAINING)
            ->orderBy('name')
            ->get()
            ->values()
            ->map(function (Category $category, int $index) use ($officeUsers, $totalScope) {
                $covered = TrainingRecord::where('category_id', $category->id)
                    ->whereIn('user_id', $officeUsers->pluck('id'))
                    ->distinct('user_id')
                    ->count('user_id');

                return [
                    'name' => $category->name,
                    'covered' => $covered,
                    'total' => $totalScope,
                    'color' => self::PALETTE[$index % count(self::PALETTE)],
                    'percent' => (int) round($covered / $totalScope * 100),
                ];
            })->all();

        $sortedStaff = collect($staffRecords)->sortByDesc('total')->values();
        $topPerformers = $sortedStaff->take(3)->values()->map(fn ($row, $index) => [
            'rank' => $index + 1,
            'name' => $row['name'],
            'score' => $row['total'],
        ])->all();

        $alerts = [];
        $gapCategories = collect($coverage)->filter(fn ($row) => $row['covered'] === 0)->take(2)->values();
        foreach ($gapCategories as $gap) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => 'book-open',
                'title' => 'Training category gap',
                'text' => $gap['name'].' has no completed training recorded for '.$officeCode.' staff this school year.',
            ];
        }

        $overdueCount = AssignmentAssignee::with('assignment')
            ->whereIn('user_id', $officeUsers->pluck('id'))
            ->whereNotIn('status', [AssignmentAssignee::STATUS_COMPLETED, AssignmentAssignee::STATUS_CANCELLED])
            ->get()
            ->filter(fn (AssignmentAssignee $assignee) => $assignee->isOverdue())
            ->count();

        if ($overdueCount > 0) {
            $alerts[] = [
                'level' => 'danger',
                'icon' => 'triangle-alert',
                'title' => $overdueCount.' overdue assignment'.($overdueCount === 1 ? '' : 's'),
                'text' => 'Some assigned trainings have passed their deadline by more than 7 days.',
            ];
        }

        if ($alerts === []) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => 'circle-check',
                'title' => 'No urgent issues',
                'text' => $officeCode.' training records are up to date this period.',
            ];
        }

        $topStats = [
            [
                'prefix' => 'Pending',
                'label' => 'Accounts',
                'sub' => "Waiting for director's action",
                'sub_color' => '#F59E0B',
                'icon' => 'user-check',
                'color' => '#3B82F6',
                'count' => count($pendingAccounts),
                'hover' => true,
            ],
            [
                'prefix' => 'Upcoming',
                'label' => 'Trainings',
                'sub' => 'Your office',
                'sub_color' => '#3B82F6',
                'icon' => 'calendar-check',
                'color' => '#06B6D4',
                'count' => count($upcomingTrainings),
                'hover' => true,
            ],
            [
                'prefix' => 'Total',
                'label' => $officeCode.' Staff',
                'sub' => null,
                'icon' => 'users',
                'color' => '#6366F1',
                'count' => count($staffRecords),
                'hover' => false,
            ],
        ];

        $attendedCount = $officeTrainingRecords->where('record_type', 'Attended')->count();
        $conductedCount = $officeTrainingRecords->where('record_type', 'Conducted')->count();

        $bottomStats = [
            [
                'prefix' => 'Record Type',
                'label' => 'Attended',
                'icon' => 'clipboard-list',
                'color' => '#3B82F6',
                'count' => $attendedCount,
                'hover' => false,
            ],
            [
                'prefix' => 'Record Type',
                'label' => 'Conducted',
                'icon' => 'clipboard-check',
                'color' => '#6366F1',
                'count' => $conductedCount,
                'hover' => false,
            ],
        ];

        return view('office-head.dashboard', compact(
            'academicYears',
            'officeCode',
            'office',
            'displayName',
            'officeColors',
            'officeTextColors',
            'filterClass',
            'pendingAccounts',
            'upcomingTrainings',
            'staffRecords',
            'coverage',
            'topPerformers',
            'alerts',
            'roleBreakdown',
            'topStats',
            'bottomStats',
        ));
    }

    public function staff(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $records = TrainingRecord::with(['category', 'roles', 'tags'])
            ->where('user_id', $user->id)
            ->orderByDesc('start_date')
            ->get();

        $assignees = AssignmentAssignee::with(['assignment.category'])
            ->where('user_id', $user->id)
            ->whereHas('assignment')
            ->get();

        $upcomingCount = $assignees
            ->filter(fn ($a) => $a->assignment && $a->assignment->deadline->gte(today()) && ! in_array($a->status, ['completed', 'cancelled'], true))
            ->count();
        $incomingCount = $assignees
            ->filter(fn ($a) => ! in_array($a->status, ['completed', 'cancelled'], true))
            ->count();

        $cards = $competencyService->cardsForUser($user);

        $roleCounts = ['Participant' => 0, 'Facilitator' => 0, 'Organizer' => 0, 'Speaker' => 0];
        foreach ($records as $record) {
            foreach ($record->roles as $roleRow) {
                if (isset($roleCounts[$roleRow->role])) {
                    $roleCounts[$roleRow->role]++;
                }
            }
        }

        $primaryStats = [
            ['prefix' => 'Upcoming', 'label' => 'Trainings', 'icon' => 'clipboard-list', 'color' => '#06B6D4', 'count' => $upcomingCount],
            ['prefix' => 'Incoming', 'label' => 'Trainings', 'icon' => 'layout-grid', 'color' => '#F59E0B', 'count' => $incomingCount],
            ['prefix' => 'View', 'label' => 'My Competencies', 'icon' => 'users', 'color' => '#10B981', 'url' => route('staff.my-competencies'), 'count' => $cards->count()],
            ['prefix' => 'Record Type', 'label' => 'Attended', 'icon' => 'clipboard-list', 'color' => '#3B82F6', 'count' => $records->where('record_type', 'Attended')->count()],
            ['prefix' => 'Record Type', 'label' => 'Conducted', 'icon' => 'clipboard-list', 'color' => '#6366F1', 'count' => $records->where('record_type', 'Conducted')->count()],
        ];

        $secondaryStats = [
            ['prefix' => 'Participating', 'label' => 'Events', 'icon' => 'clipboard-list', 'color' => '#3B82F6', 'modal' => 'participant', 'modal_title' => 'Participant Events', 'count' => $roleCounts['Participant']],
            ['prefix' => 'Facilitating', 'label' => 'Events', 'icon' => 'file-text', 'color' => '#F59E0B', 'modal' => 'facilitating', 'modal_title' => 'Facilitating Events', 'count' => $roleCounts['Facilitator']],
            ['prefix' => 'Organizing', 'label' => 'Events', 'icon' => 'layout-grid', 'color' => '#06B6D4', 'modal' => 'organizing', 'modal_title' => 'Organizing Events', 'count' => $roleCounts['Organizer']],
            ['prefix' => 'Speaking', 'label' => 'Events', 'icon' => 'users', 'color' => '#6366F1', 'modal' => 'speaking', 'modal_title' => 'Speaking Events', 'count' => $roleCounts['Speaker']],
        ];

        $breakdownLegend = [
            ['label' => 'Participant', 'color' => '#3B82F6', 'count' => $roleCounts['Participant']],
            ['label' => 'Facilitator', 'color' => '#10B981', 'count' => $roleCounts['Facilitator']],
            ['label' => 'Organizer', 'color' => '#F59E0B', 'count' => $roleCounts['Organizer']],
            ['label' => 'Speaker', 'color' => '#8B5CF6', 'count' => $roleCounts['Speaker']],
        ];

        $coverage = Category::ofType(Category::TYPE_TRAINING)
            ->orderBy('name')
            ->get()
            ->values()
            ->map(function (Category $category, int $index) use ($records) {
                $count = $records->where('category_id', $category->id)->count();

                return [
                    'name' => $category->name,
                    'covered' => $count,
                    'total' => max(1, $count),
                    'color' => self::PALETTE[$index % count(self::PALETTE)],
                    'percent' => $count > 0 ? 100 : 0,
                ];
            })->all();

        $alerts = [];
        $gapCategories = collect($coverage)->filter(fn ($row) => $row['covered'] === 0)->take(2);
        foreach ($gapCategories as $gap) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => 'book-open',
                'title' => 'Training category gap',
                'text' => $gap['name'].' has no training recorded for you this school year.',
            ];
        }

        $overdueCount = $assignees->filter(fn ($a) => $a->isOverdue())->count();
        if ($overdueCount > 0) {
            $alerts[] = [
                'level' => 'danger',
                'icon' => 'triangle-alert',
                'title' => $overdueCount.' overdue assignment'.($overdueCount === 1 ? '' : 's'),
                'text' => 'Please complete or update your assigned trainings.',
            ];
        }

        if ($alerts === []) {
            $alerts[] = [
                'level' => 'warning',
                'icon' => 'circle-check',
                'title' => 'No urgent issues',
                'text' => 'Your training records are up to date this period.',
            ];
        }

        $modalEvents = ['participant' => [], 'facilitating' => [], 'organizing' => [], 'speaking' => []];
        $roleMap = [
            'Participant' => 'participant',
            'Facilitator' => 'facilitating',
            'Organizer' => 'organizing',
            'Speaker' => 'speaking',
        ];

        foreach ($records as $record) {
            foreach ($record->roles as $roleRow) {
                $key = $roleMap[$roleRow->role] ?? null;
                if (! $key) {
                    continue;
                }

                $modalEvents[$key][] = [
                    'title' => $record->title,
                    'category' => $record->category?->name,
                    'venue' => $record->venue,
                    'date' => $record->start_date?->format('M j, Y'),
                    'url' => route('staff.my-trainings'),
                ];
            }
        }

        return view('staff.dashboard', compact(
            'academicYears',
            'primaryStats',
            'secondaryStats',
            'breakdownLegend',
            'coverage',
            'alerts',
            'modalEvents',
        ));
    }

    private static function contrastTextColor(string $hex): string
    {
        $channels = array_map(fn ($part) => hexdec($part) / 255, str_split(ltrim($hex, '#'), 2));
        [$r, $g, $b] = array_map(
            fn ($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4,
            $channels
        );
        $luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
        $whiteContrast = 1.05 / ($luminance + 0.05);
        $navyContrast = ($luminance + 0.05) / (0.0228 + 0.05);

        return $navyContrast > $whiteContrast ? '#1B2559' : '#FFFFFF';
    }
}
