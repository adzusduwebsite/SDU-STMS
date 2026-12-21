@extends('layouts.office-head')

@php
    if (false) {
    $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
    $office = $officeCode;
    $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

    // Office badge palette, matching the Unit Director dashboard.
    $officeColors = [
        'SDU' => '#4318FF',
        'ACCA' => '#F59E0B',
        'ACES' => '#10B981',
        'ACLG' => '#EF4444',
        'APC' => '#06B6D4',
        'CCES' => '#8B5CF6',
        'ALTEC' => '#F97316',
    ];

    // Picks white or dark navy text, whichever reads better on the given color.
    $officeTextColors = array_map(static function (string $hex): string {
        $channels = array_map(fn ($part) => hexdec($part) / 255, str_split(ltrim($hex, '#'), 2));
        [$r, $g, $b] = array_map(
            fn ($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4,
            $channels
        );
        $luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;

        $whiteContrast = 1.05 / ($luminance + 0.05);
        $navyContrast = ($luminance + 0.05) / (0.0228 + 0.05);

        return $navyContrast > $whiteContrast ? '#1B2559' : '#FFFFFF';
    }, $officeColors);

    $filterClass = 'h-9 rounded-lg border border-slate-300 bg-white px-2 text-[11px] font-bold text-[#1B2559] shadow-sm '
        . 'focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20';

    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    // Frontend preview data: exactly one record per card / table.
    $pendingAccounts = [
        ['name' => 'Juan Dela Cruz', 'email' => 'juan@adzu.edu.ph', 'requested_office' => $officeCode],
    ];

    $upcomingTrainings = [
        [
            'name' => $displayName,
            'training' => 'Disaster Risk Reduction',
            'office' => $officeCode,
            'role' => 'Participant',
            'category' => 'Environmental Stewardship',
            'date' => 'May 12, 2026',
        ],
    ];

    $staffRecords = [
        ['name' => $displayName, 'total' => 6, 'facilitated' => 1, 'participated' => 2, 'organize' => 3, 'speaker' => 0],
    ];

    $coverage = [
        ['name' => 'Environmental Stewardship', 'covered' => 1, 'total' => 1, 'color' => '#3B82F6'],
    ];

    foreach ($coverage as &$coverageRow) {
        $coverageRow['percent'] = (int) round($coverageRow['covered'] / max(1, $coverageRow['total']) * 100);
    }
    unset($coverageRow);

    $topPerformers = [
        ['rank' => 1, 'name' => $displayName, 'score' => $staffRecords[0]['total']],
    ];

    // Needs Attention items, scoped to this office's own staff and trainings.
    $alerts = [
        [
            'level' => 'warning',
            'icon' => 'book-open',
            'title' => 'Training category gap',
            'text' => 'Cultural Heritage & Arts has no completed training recorded for ' . $officeCode . ' staff this school year.',
        ],
        [
            'level' => 'danger',
            'icon' => 'user-x',
            'title' => 'Speaker role gap',
            'text' => $displayName . ' has 0 Speaker roles this period. Consider a speaking engagement.',
        ],
    ];

    // Everything below is derived from the single records above so the numbers stay consistent.
    $record = $staffRecords[0];
    $roleTotal = max(1, $record['facilitated'] + $record['participated'] + $record['organize'] + $record['speaker']);
    $rolePart = static fn (int $count): array => [
        'percent' => number_format($count / $roleTotal * 100, 1) . '%',
        'count' => $count,
        'width' => round($count / $roleTotal * 100, 1),
    ];

    $roleBreakdown = [
        ['label' => 'Participant', 'color' => '#3B82F6'] + $rolePart($record['participated']),
        ['label' => 'Facilitator', 'color' => '#10B981'] + $rolePart($record['facilitated']),
        ['label' => 'Organizer', 'color' => '#F59E0B'] + $rolePart($record['organize']),
        ['label' => 'Speaker', 'color' => '#8B5CF6'] + $rolePart($record['speaker']),
    ];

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
            'label' => $officeCode . ' Staff',
            'sub' => null,
            'icon' => 'users',
            'color' => '#6366F1',
            'count' => count($staffRecords),
            'hover' => false,
        ],
    ];

    $bottomStats = [
        [
            'prefix' => 'Record Type',
            'label' => 'Attended',
            'icon' => 'clipboard-list',
            'color' => '#3B82F6',
            'count' => $record['participated'],
            'hover' => false,
        ],
        [
            'prefix' => 'Record Type',
            'label' => 'Conducted',
            'icon' => 'clipboard-check',
            'color' => '#6366F1',
            'count' => $record['facilitated'] + $record['organize'] + $record['speaker'],
            'hover' => false,
        ],
    ];
    }
@endphp

@section('title', 'Office Head Dashboard | SDU-STMS')

@push('styles')
    @vite('resources/css/office-head/dashboard.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">

            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1
                        id="welcomeHeading"
                        data-authenticated-name="{{ auth()->user()?->name ?? '' }}"
                        class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]"
                    >
                        Welcome, {{ auth()->user()?->name ?? 'Office Head' }}!
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        {{ $officeCode }} Office overview — focused oversight and insights for your unit.
                    </p>
                </div>
            </div>

            <div class="ml-auto flex w-full shrink-0 flex-wrap items-center justify-end gap-2 xl:mr-[240px] xl:w-auto">
                <div class="relative">
                    <label for="academicYear" class="sr-only">Academic year</label>

                    <select
                        id="academicYear"
                        class="h-9 w-auto min-w-[185px] max-w-full appearance-none rounded-lg border border-[#1A237E] bg-white
                               pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                               focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                    >
                        @foreach ($academicYears as $year)
                            <option value="{{ $year }}" @selected($loop->first)>
                                Academic Year {{ $year }}
                            </option>
                        @endforeach
                    </select>

                    <i
                        data-lucide="chevron-down"
                        class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                    ></i>
                </div>

                <a
                    href="{{ route('office-head.trainings', ['tab' => 'assigned-to-staff', 'assign' => '1']) }}"
                    class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                           font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                >
                    <i data-lucide="calendar-plus" class="h-4 w-4" aria-hidden="true"></i>
                    Assign Training
                </a>
            </div>
        </div>
    </header>

    <!-- Office Head dashboard content -->
    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">

        <!-- Summary cards: accounts, trainings, staff -->
        <section aria-label="Office summary">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($topStats as $stat)
                    <article
                        @class([
                            'flex min-w-0 items-center justify-between gap-3.5 rounded-xl border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm',
                            'office-card' => $stat['hover'],
                            'cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40' => in_array($stat['prefix'], ['Pending', 'Upcoming'], true),
                        ])
                        @if ($stat['prefix'] === 'Pending')
                            role="button"
                            tabindex="0"
                            data-pending-accounts-open
                            aria-haspopup="dialog"
                            aria-controls="pendingAccountsModal"
                            aria-expanded="false"
                            aria-label="View pending account registrations"
                        @elseif ($stat['prefix'] === 'Upcoming')
                            role="button"
                            tabindex="0"
                            data-upcoming-trainings-open
                            aria-haspopup="dialog"
                            aria-controls="upcomingTrainingsModal"
                            aria-expanded="false"
                            aria-label="View upcoming trainings"
                        @endif
                    >
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
                                style="background-color: {{ $stat['color'] }}"
                            >
                                <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                            </span>

                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold leading-tight text-[#1B2559]">
                                    {{ $stat['prefix'] }}
                                </p>
                                <p class="text-[16px] font-bold leading-tight text-[#1B2559]">
                                    {{ $stat['label'] }}
                                </p>

                                @if (! empty($stat['sub']))
                                    <p
                                        class="mt-0.5 text-[9px] font-bold uppercase leading-tight tracking-wide"
                                        style="color: {{ $stat['sub_color'] }}"
                                    >
                                        {{ $stat['sub'] }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <p
                            class="shrink-0 text-[30px] font-bold leading-none"
                            style="color: {{ $stat['color'] }}"
                        >
                            {{ $stat['count'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Summary cards: training records -->
        <section class="mt-6" aria-label="Training record summary">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($bottomStats as $stat)
                    <article @class([
                        'flex min-w-0 items-center justify-between gap-3.5 rounded-xl border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm',
                        'office-card' => $stat['hover'],
                    ])>
                        <div class="flex min-w-0 items-center gap-3.5">
                            <span
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
                                style="background-color: {{ $stat['color'] }}"
                            >
                                <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                            </span>

                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold leading-tight text-[#1B2559]">
                                    {{ $stat['prefix'] }}
                                </p>
                                <p class="text-[16px] font-bold leading-tight text-[#1B2559]">
                                    {{ $stat['label'] }}
                                </p>
                            </div>
                        </div>

                        <p
                            class="shrink-0 text-[30px] font-bold leading-none"
                            style="color: {{ $stat['color'] }}"
                        >
                            {{ $stat['count'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Training Role Breakdown and Needs Attention -->
        <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2 lg:items-stretch" aria-label="Training insights">

            <!-- Training Role Breakdown -->
            <article class="rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-[22px] font-bold leading-tight text-[#1B2559]">
                    Training Role Breakdown
                </h2>
                <p class="mt-1 text-[13px] leading-snug text-slate-500">
                    {{ $officeCode }} only — counts and percentages by role or category for your office.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-x-3 gap-y-3">
                    <div class="flex min-w-0 items-center gap-2">
                        <label for="officeFilter" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Office:</label>

                        <div class="relative min-w-0">
                            <select
                                id="officeFilter"
                                data-office-locked
                                disabled
                                aria-disabled="true"
                                tabindex="-1"
                                title="Locked to your signed-in office"
                                class="h-10 w-[140px] max-w-full cursor-default appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-8 text-[13px] font-bold text-[#1B2559] shadow-sm sm:w-[155px]
                                       disabled:opacity-100 focus:outline-none"
                            >
                                <option value="{{ $officeCode }}" selected>{{ $officeCode }}</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center gap-2">
                        <label for="breakdownMode" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Breakdown:</label>

                        <div class="relative min-w-0">
                            <select
                                id="breakdownMode"
                                class="h-10 w-[140px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-8 text-[13px] text-[#1B2559] shadow-sm transition sm:w-[155px]
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="role">By Role</option>
                                <option value="category">By Category</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center gap-2">
                        <label for="categoryFilter" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Category:</label>

                        <div class="relative min-w-0">
                            <select
                                id="categoryFilter"
                                class="h-10 w-[200px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-8 text-[13px] text-[#1B2559] shadow-sm transition sm:w-[275px]
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="">All Categories</option>
                                @foreach ($coverage as $category)
                                    <option value="{{ $category['name'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>
                </div>

                <div class="mt-4 flex h-7 w-full overflow-hidden rounded-full bg-[#E2E8F0]" role="img"
                     aria-label="Share of each training role">
                    @foreach ($roleBreakdown as $role)
                        @if ($role['width'] > 0)
                            <div
                                class="h-full"
                                style="width: {{ $role['width'] }}%; background-color: {{ $role['color'] }}"
                            ></div>
                        @endif
                    @endforeach
                </div>

                <ul class="mt-4 flex flex-wrap items-center justify-between gap-x-5 gap-y-2">
                    @foreach ($roleBreakdown as $role)
                        <li class="flex items-center gap-1.5 text-[13px] font-bold text-[#1B2559]">
                            <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $role['color'] }}"></span>
                            <span class="min-w-0">
                                {{ $role['label'] }} ({{ $role['percent'] }} / {{ $role['count'] }})
                            </span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <!-- Needs Attention -->
            <article class="flex flex-col rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-sm">
                <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                    Needs Attention
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-500">
                    Office-specific items that need your follow-up ({{ $officeCode }} only).
                </p>

                {{-- Matches the Unit Director card; alerts stay office-scoped. --}}
                <div class="dashboard-scroll mt-4 min-h-[120px] flex-1 space-y-2 overflow-y-auto overscroll-contain pr-1" tabindex="0" role="region" aria-label="Needs attention alerts">
                    @foreach ($alerts as $alert)
                        @php $isDanger = $alert['level'] === 'danger'; @endphp

                        <div
                            @class([
                                'flex w-full items-center gap-3 rounded-lg border-l-4 px-3 py-3 text-left',
                                'border-[#EF4444] bg-[#FEE2E2]' => $isDanger,
                                'border-[#F59E0B] bg-[#FEF3C7]' => ! $isDanger,
                            ])
                        >
                            <span @class([
                                'flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white',
                                'text-[#B91C1C]' => $isDanger,
                                'text-[#92400E]' => ! $isDanger,
                            ])>
                                <i data-lucide="{{ $alert['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </span>

                            <span class="min-w-0 flex-1">
                                <span @class([
                                    'block text-[12px] font-bold leading-tight',
                                    'text-[#B91C1C]' => $isDanger,
                                    'text-[#92400E]' => ! $isDanger,
                                ])>{{ $alert['title'] }}</span>
                                <span @class([
                                    'mt-0.5 block text-[11px] leading-snug',
                                    'text-[#7F1D1D]' => $isDanger,
                                    'text-[#78350F]' => ! $isDanger,
                                ])>{{ $alert['text'] }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Office Staff Records -->
        <section class="mt-6" aria-labelledby="staff-records-heading">
            <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="staff-records-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        {{ $officeCode }} Staff Records
                    </h2>

                    <div class="no-print flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            id="exportPrintButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Export / Print
                        </button>

                        <div class="relative">
                            <label for="staffSearch" class="sr-only">Search staff by name</label>
                            <input
                                type="search"
                                id="staffSearch"
                                placeholder="Search staff by name..."
                                class="h-9 w-[200px] rounded-lg border border-slate-300 bg-white px-3 text-[11px]
                                       text-[#1B2559] shadow-sm transition placeholder:text-slate-400
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                        </div>
                    </div>
                </div>

                <div
                    id="staffExportPrintPanel"
                    class="no-print mt-4 hidden rounded-lg border border-slate-200 bg-[#FAFBFF] px-3 py-2.5"
                >
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="flex h-9 cursor-pointer items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                            <input type="checkbox" checked data-staff-column="total" class="h-4 w-4 rounded border-slate-300 accent-[#10B981]">
                            <span>Total Trainings</span>
                        </label>
                        <label class="flex h-9 cursor-pointer items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                            <input type="checkbox" checked data-staff-column="facilitated" class="h-4 w-4 rounded border-slate-300 accent-[#10B981]">
                            <span>Facilitated</span>
                        </label>
                        <label class="flex h-9 cursor-pointer items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                            <input type="checkbox" checked data-staff-column="participated" class="h-4 w-4 rounded border-slate-300 accent-[#10B981]">
                            <span>Participated</span>
                        </label>
                        <label class="flex h-9 cursor-pointer items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                            <input type="checkbox" checked data-staff-column="organize" class="h-4 w-4 rounded border-slate-300 accent-[#10B981]">
                            <span>Organized</span>
                        </label>
                        <label class="flex h-9 cursor-pointer items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                            <input type="checkbox" checked data-staff-column="speaker" class="h-4 w-4 rounded border-slate-300 accent-[#10B981]">
                            <span>Speaker</span>
                        </label>
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            id="printAllStaffButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669]"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Print All
                        </button>
                        <button
                            type="button"
                            id="printSelectedStaffButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669]"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Print Selected
                        </button>
                        <button
                            type="button"
                            id="exportSelectedStaffButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669]"
                        >
                            <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                            Export Selected
                        </button>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto rounded-lg">
                    <table class="print-table w-full min-w-[900px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th scope="col" class="h-9 w-[34%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                <th scope="col" data-staff-column="total" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                <th scope="col" data-staff-column="facilitated" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                <th scope="col" data-staff-column="participated" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                <th scope="col" data-staff-column="organize" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organize</th>
                                <th scope="col" data-staff-column="speaker" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($staffRecords as $staffRow)
                                <tr
                                    data-staff-row
                                    data-name="{{ strtolower($staffRow['name']) }}"
                                    class="transition-colors hover:bg-[#FAFBFF]"
                                >
                                    <td class="px-3 py-3.5 text-[13px] font-bold text-[#1B2559]">
                                        {{ $staffRow['name'] }}
                                    </td>
                                    <td data-staff-column="total" class="px-3 py-3.5 text-[13px] text-[#1B2559]">{{ $staffRow['total'] }}</td>
                                    <td data-staff-column="facilitated" class="px-3 py-3.5 text-[13px] text-[#1B2559]">{{ $staffRow['facilitated'] }}</td>
                                    <td data-staff-column="participated" class="px-3 py-3.5 text-[13px] text-[#1B2559]">{{ $staffRow['participated'] }}</td>
                                    <td data-staff-column="organize" class="px-3 py-3.5 text-[13px] text-[#1B2559]">{{ $staffRow['organize'] }}</td>
                                    <td data-staff-column="speaker" class="px-3 py-3.5 text-[13px] text-[#1B2559]">{{ $staffRow['speaker'] }}</td>
                                </tr>
                            @endforeach

                            <tr data-search-empty class="hidden">
                                <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                    No staff found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <!-- Training Category Coverage -->
        <section class="mt-6" aria-labelledby="coverage-heading">
            <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="coverage-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Training Category Coverage
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Competency coverage across {{ $officeCode }} staff (same categories as SDU-wide reporting).
                        </p>
                    </div>

                    <div class="no-print flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <label for="coverageOffice" class="sr-only">Office</label>
                            <select
                                id="coverageOffice"
                                data-office-locked
                                disabled
                                aria-disabled="true"
                                tabindex="-1"
                                title="Locked to your signed-in office"
                                class="h-9 w-[125px] max-w-full cursor-default appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm
                                       disabled:opacity-100 focus:outline-none"
                            >
                                <option value="{{ $officeCode }}" selected>{{ $officeCode }}</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>

                        <button
                            type="button"
                            id="coverageExportButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                            Export
                        </button>
                    </div>
                </div>

                <div class="dashboard-scroll mt-4 max-h-[320px] space-y-2 overflow-y-auto pr-1">
                    @foreach ($coverage as $row)
                        <div class="rounded-lg border border-slate-100 border-l-4 border-l-[#1A237E] bg-[#FAFBFF] px-3 py-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[13px] font-bold text-[#1B2559]">{{ $row['name'] }}</p>
                                <p class="text-[12px] font-bold" style="color: {{ $row['color'] }}">
                                    {{ $row['covered'] }}/{{ $row['total'] }} staff ({{ $row['percent'] }}%)
                                </p>
                            </div>

                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-[#E2E8F0]">
                                <div
                                    class="h-full rounded-full"
                                    style="width: {{ $row['percent'] }}%; background-color: {{ $row['color'] }}"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>
        </section>

        <!-- Top Performers -->
        <section class="mt-6" aria-labelledby="top-performers-heading">
            <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="top-performers-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Top Performers
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            {{ $officeCode }} rankings by training involvement (same metrics as the Director dashboard).
                        </p>
                    </div>

                    <div class="no-print flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <label for="performersOffice" class="sr-only">Office</label>
                            <select
                                id="performersOffice"
                                data-office-locked
                                disabled
                                aria-disabled="true"
                                tabindex="-1"
                                title="Locked to your signed-in office"
                                class="h-9 w-[100px] cursor-default appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-7 text-[11px] font-bold text-[#1B2559] shadow-sm
                                       disabled:opacity-100 focus:outline-none"
                            >
                                <option value="{{ $officeCode }}" selected>{{ $officeCode }}</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>

                        <div class="relative">
                            <label for="performersCategory" class="sr-only">Category</label>
                            <select
                                id="performersCategory"
                                class="h-9 w-[190px] appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-7 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="">All Categories</option>
                                @foreach ($coverage as $category)
                                    <option value="{{ $category['name'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>

                        <div class="relative">
                            <label for="performersMetric" class="sr-only">Ranking metric</label>
                            <select
                                id="performersMetric"
                                class="h-9 w-[185px] appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-7 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="total">Most Total Trainings</option>
                                <option value="facilitated">Most Facilitated</option>
                                <option value="organized">Most Organized</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>

                        <button
                            type="button"
                            id="performersExportButton"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                            Export
                        </button>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto rounded-lg border border-[#F4F7FE]">
                    <table class="print-table w-full min-w-[900px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th scope="col" class="h-9 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Rank</th>
                                <th scope="col" class="h-9 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                <th scope="col" class="h-9 px-3 text-right text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Score</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($topPerformers as $performer)
                                <tr class="border-t border-[#F4F7FE] transition-colors hover:bg-[#FAFBFF]">
                                    <td class="px-3 py-3.5 text-[13px] font-bold text-[#4318FF]">
                                        #{{ $performer['rank'] }}
                                    </td>
                                    <td class="px-3 py-3.5 text-[13px] font-bold text-[#1B2559]">
                                        {{ $performer['name'] }}
                                    </td>
                                    <td class="px-3 py-3.5 text-right text-[13px] font-bold text-[#1B2559]">
                                        {{ $performer['score'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    {{-- ========== Pending Account Registrations modal ========== --}}
    <div
        id="pendingAccountsModal"
        class="no-print fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="pendingAccountsTitle"
        aria-hidden="true"
    >
        <div
            data-modal-panel
            tabindex="-1"
            class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-4xl overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700">
                        <i data-lucide="user-round-plus" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="pendingAccountsTitle" class="text-[18px] font-bold text-[#1B2559]">
                        Pending Account Registrations
                    </h2>
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#FEF3C7] px-3.5 text-[11px] font-bold text-[#92400E]">
                        <i data-lucide="clock-3" class="h-4 w-4" aria-hidden="true"></i>
                        Awaiting Director action
                    </span>
                    <button
                        type="button"
                        id="pendingAccountsClose"
                        aria-label="Close pending account registrations"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#1B2559] transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                <div class="dashboard-scroll max-h-[360px] overflow-y-auto">
                    <table class="w-full min-w-[640px] border-collapse text-left">
                        <thead>
                            <tr>
                                @foreach (['Name', 'Email', 'Requested Office', 'Action'] as $th)
                                    <th scope="col" class="sticky top-0 z-10 whitespace-nowrap bg-slate-50 px-3 py-3 text-left align-middle text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendingAccounts as $account)
                                <tr class="border-t border-slate-200">
                                    <td class="whitespace-nowrap px-3 py-3 align-middle text-[13px] font-bold text-[#1B2559]">
                                        {{ $account['name'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle text-[13px] text-[#1B2559]">
                                        {{ $account['email'] }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle">
                                        <span
                                            class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-bold"
                                            style="background-color: {{ $officeColors[$account['requested_office']] ?? '#64748B' }}; color: {{ $officeTextColors[$account['requested_office']] ?? '#FFFFFF' }}"
                                        >
                                            {{ $account['requested_office'] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle">
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full bg-[#FEF3C7] px-2.5 py-1 text-[10px] font-bold text-[#92400E]">
                                            <i data-lucide="shield" class="h-3 w-3" aria-hidden="true"></i>
                                            SDU Director only
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                        No pending account registrations.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ========== Upcoming Trainings modal ========== --}}
    <div
        id="upcomingTrainingsModal"
        class="no-print fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="upcomingTrainingsTitle"
        aria-hidden="true"
    >
        <div
            data-modal-panel
            tabindex="-1"
            class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-5xl overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
        >
            <div class="flex items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700">
                        <i data-lucide="calendar-clock" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="upcomingTrainingsTitle" class="text-[18px] font-bold text-[#1B2559]">
                        Upcoming Trainings
                    </h2>
                </div>
                <button
                    type="button"
                    data-upcoming-close
                    aria-label="Close upcoming trainings"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#1B2559] transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                >
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                </button>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <label for="upcomingSearch" class="sr-only">Search by name</label>
                <input
                    type="search"
                    id="upcomingSearch"
                    placeholder="Search by name..."
                    class="h-9 min-w-[180px] flex-1 rounded-lg border border-slate-300 bg-white px-3 text-[11px]
                           text-[#1B2559] shadow-sm placeholder:text-slate-400
                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                >

                <label for="upcomingOffice" class="sr-only">Office</label>
                <select
                    id="upcomingOffice"
                    data-office-locked
                    disabled
                    aria-disabled="true"
                    tabindex="-1"
                    title="Locked to your signed-in office"
                    class="{{ $filterClass }} cursor-default disabled:opacity-100"
                >
                    <option value="{{ $officeCode }}" selected>{{ $officeCode }}</option>
                </select>

                <select id="upcomingRole" aria-label="Role" class="{{ $filterClass }}">
                    <option value="">All Roles</option>
                    <option value="Participant">Participant</option>
                    <option value="Facilitator">Facilitator</option>
                    <option value="Organizer">Organizer</option>
                    <option value="Speaker">Speaker</option>
                </select>

                <select id="upcomingCategory" aria-label="Category" class="{{ $filterClass }}">
                    <option value="">All Categories</option>
                    @foreach ($coverage as $category)
                        <option value="{{ $category['name'] }}">{{ $category['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                <div class="dashboard-scroll max-h-[360px] overflow-y-auto">
                    <table class="w-full min-w-[820px] border-collapse text-left">
                        <thead>
                            <tr>
                                @foreach (['Name', 'Training', 'Office', 'Role', 'Category', 'Date'] as $th)
                                    <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">{{ $th }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingTrainings as $training)
                                <tr
                                    data-upcoming-row
                                    data-name="{{ strtolower($training['name']) }}"
                                    data-training="{{ strtolower($training['training']) }}"
                                    data-office="{{ $training['office'] }}"
                                    data-role="{{ $training['role'] }}"
                                    data-category="{{ $training['category'] }}"
                                    class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]"
                                >
                                    <td class="whitespace-nowrap px-3 py-3 text-[13px] font-bold text-[#1B2559]">
                                        {{ $training['name'] }}
                                    </td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">
                                        {{ $training['training'] }}
                                    </td>
                                    <td class="px-3 py-3">
                                        <span
                                            class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-bold"
                                            style="background-color: {{ $officeColors[$training['office']] ?? '#64748B' }}; color: {{ $officeTextColors[$training['office']] ?? '#FFFFFF' }}"
                                        >
                                            {{ $training['office'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['role'] }}</td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['category'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['date'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                        No upcoming trainings.
                                    </td>
                                </tr>
                            @endforelse

                            <tr data-upcoming-empty class="hidden">
                                <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                    No upcoming trainings found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const pendingModal = document.getElementById('pendingAccountsModal');
            const pendingModalPanel = pendingModal?.querySelector('[data-modal-panel]');
            const pendingModalClose = document.getElementById('pendingAccountsClose');
            const pendingAccountsTrigger = document.querySelector('[data-pending-accounts-open]');
            let pendingModalOpener = null;

            const lockBodyScroll = () => {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

                document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                document.body.classList.add('scroll-locked');
            };

            const unlockBodyScroll = () => {
                document.body.classList.remove('scroll-locked');
            };

            const closePendingAccountsModal = () => {
                if (!pendingModal) return;

                pendingModal.classList.add('hidden');
                pendingModal.classList.remove('flex');
                pendingModal.setAttribute('aria-hidden', 'true');
                pendingAccountsTrigger?.setAttribute('aria-expanded', 'false');
                unlockBodyScroll();

                if (pendingModalOpener && document.contains(pendingModalOpener)) {
                    pendingModalOpener.focus({ preventScroll: true });
                }

                pendingModalOpener = null;
            };

            const openPendingAccountsModal = () => {
                if (!pendingModal || !pendingAccountsTrigger) return;

                pendingModalOpener = pendingAccountsTrigger;
                pendingModal.classList.remove('hidden');
                pendingModal.classList.add('flex');
                pendingModal.setAttribute('aria-hidden', 'false');
                pendingAccountsTrigger.setAttribute('aria-expanded', 'true');
                lockBodyScroll();
                pendingModalClose?.focus({ preventScroll: true });
            };

            pendingAccountsTrigger?.addEventListener('click', openPendingAccountsModal);
            pendingAccountsTrigger?.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                openPendingAccountsModal();
            });
            pendingModalClose?.addEventListener('click', closePendingAccountsModal);

            pendingModal?.addEventListener('click', (event) => {
                if (pendingModalPanel && !pendingModalPanel.contains(event.target)) {
                    closePendingAccountsModal();
                }
            });

            pendingModal?.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closePendingAccountsModal();
                    return;
                }

                if (event.key !== 'Tab') return;

                const focusable = [...pendingModal.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), ' +
                    'select:not([disabled]), textarea:not([disabled]), ' +
                    '[tabindex]:not([tabindex="-1"])'
                )].filter((element) => element.getClientRects().length > 0);

                if (focusable.length === 0) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });

            const upcomingModal = document.getElementById('upcomingTrainingsModal');
            const upcomingModalPanel = upcomingModal?.querySelector('[data-modal-panel]');
            const upcomingModalClose = upcomingModal?.querySelector('[data-upcoming-close]');
            const upcomingTrainingsTrigger = document.querySelector('[data-upcoming-trainings-open]');
            let upcomingModalOpener = null;

            const closeUpcomingTrainingsModal = () => {
                if (!upcomingModal) return;

                upcomingModal.classList.add('hidden');
                upcomingModal.classList.remove('flex');
                upcomingModal.setAttribute('aria-hidden', 'true');
                upcomingTrainingsTrigger?.setAttribute('aria-expanded', 'false');
                unlockBodyScroll();

                if (upcomingModalOpener && document.contains(upcomingModalOpener)) {
                    upcomingModalOpener.focus({ preventScroll: true });
                }

                upcomingModalOpener = null;
            };

            const openUpcomingTrainingsModal = () => {
                if (!upcomingModal || !upcomingTrainingsTrigger) return;

                upcomingModalOpener = upcomingTrainingsTrigger;
                upcomingModal.classList.remove('hidden');
                upcomingModal.classList.add('flex');
                upcomingModal.setAttribute('aria-hidden', 'false');
                upcomingTrainingsTrigger.setAttribute('aria-expanded', 'true');
                lockBodyScroll();
                upcomingModalPanel?.focus({ preventScroll: true });
            };

            upcomingTrainingsTrigger?.addEventListener('click', openUpcomingTrainingsModal);
            upcomingTrainingsTrigger?.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter' && event.key !== ' ') return;
                event.preventDefault();
                openUpcomingTrainingsModal();
            });
            upcomingModalClose?.addEventListener('click', closeUpcomingTrainingsModal);

            upcomingModal?.addEventListener('click', (event) => {
                if (upcomingModalPanel && !upcomingModalPanel.contains(event.target)) {
                    closeUpcomingTrainingsModal();
                }
            });

            upcomingModal?.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeUpcomingTrainingsModal();
                    return;
                }

                if (event.key !== 'Tab') return;

                const focusable = [...upcomingModal.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), ' +
                    'select:not([disabled]), textarea:not([disabled]), ' +
                    '[tabindex]:not([tabindex="-1"])'
                )].filter((element) => element.getClientRects().length > 0);

                if (focusable.length === 0) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });

            const upcomingSearch = document.getElementById('upcomingSearch');
            const upcomingOffice = document.getElementById('upcomingOffice');
            const upcomingRole = document.getElementById('upcomingRole');
            const upcomingCategory = document.getElementById('upcomingCategory');
            const upcomingRows = [...document.querySelectorAll('[data-upcoming-row]')];
            const upcomingEmpty = document.querySelector('[data-upcoming-empty]');

            const filterUpcomingTrainings = () => {
                const query = (upcomingSearch?.value ?? '').trim().toLowerCase();
                const office = upcomingOffice?.value ?? '';
                const role = upcomingRole?.value ?? '';
                const category = upcomingCategory?.value ?? '';
                let visible = 0;

                upcomingRows.forEach((row) => {
                    const matches = (!query
                            || (row.dataset.name ?? '').includes(query)
                            || (row.dataset.training ?? '').includes(query))
                        && (!office || row.dataset.office === office)
                        && (!role || row.dataset.role === role)
                        && (!category || row.dataset.category === category);

                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        visible += 1;
                    }
                });

                upcomingEmpty?.classList.toggle('hidden', visible > 0);
            };

            upcomingSearch?.addEventListener('input', filterUpcomingTrainings);
            upcomingRole?.addEventListener('change', filterUpcomingTrainings);
            upcomingCategory?.addEventListener('change', filterUpcomingTrainings);

            const welcomeHeading = document.getElementById('welcomeHeading');

            if (welcomeHeading && !welcomeHeading.dataset.authenticatedName) {
                try {
                    const displayName = sessionStorage.getItem('sdu-stms:display-name');

                    if (displayName) {
                        welcomeHeading.textContent = `Welcome, ${displayName}`;
                    }
                } catch {
                    // Keep the default heading when browser storage is unavailable.
                }
            }

            const searchInput = document.getElementById('staffSearch');
            const staffRows = [...document.querySelectorAll('[data-staff-row]')];
            const emptyRow = document.querySelector('[data-search-empty]');

            const filterStaff = () => {
                const query = searchInput?.value.trim().toLowerCase() ?? '';
                let visible = 0;

                staffRows.forEach((row) => {
                    const matches = !query || (row.dataset.name ?? '').includes(query);
                    row.classList.toggle('hidden', !matches);

                    if (matches) {
                        visible += 1;
                    }
                });

                emptyRow?.classList.toggle('hidden', visible > 0);
            };

            searchInput?.addEventListener('input', filterStaff);

            const columnCheckboxes = [...document.querySelectorAll('[data-staff-column][type="checkbox"]')];
            const panel = document.getElementById('staffExportPrintPanel');

            document.getElementById('exportPrintButton')?.addEventListener('click', () => {
                panel?.classList.toggle('hidden');
            });

            const syncColumns = () => {
                columnCheckboxes.forEach((checkbox) => {
                    const column = checkbox.dataset.staffColumn;
                    document.querySelectorAll(`[data-staff-column="${column}"]:not([type="checkbox"])`).forEach((cell) => {
                        cell.classList.toggle('staff-column-hidden', !checkbox.checked);
                    });
                });
            };

            columnCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', syncColumns));
            syncColumns();

            const staffPrintCard = document.getElementById('staffSearch')?.closest('article');

            document.getElementById('printAllStaffButton')?.addEventListener('click', async () => {
                staffRows.forEach((row) => {
                    row.classList.remove('staff-print-hidden');
                    row.classList.remove('hidden');
                });
                await window.StmsExport.printContent(
                    @json($officeCode) + ' Staff Records',
                    staffPrintCard,
                    window.StmsExport.generatedMeta(@json($displayName) + ' — ' + @json($officeCode))
                );
                filterStaff();
            });

            document.getElementById('printSelectedStaffButton')?.addEventListener('click', async () => {
                staffRows.forEach((row) => {
                    row.classList.toggle('staff-print-hidden', row.classList.contains('hidden'));
                });
                await window.StmsExport.printContent(
                    @json($officeCode) + ' Staff Records',
                    staffPrintCard,
                    window.StmsExport.generatedMeta(@json($displayName) + ' — ' + @json($officeCode))
                );
                staffRows.forEach((row) => row.classList.remove('staff-print-hidden'));
            });

            window.addEventListener('afterprint', () => {
                staffRows.forEach((row) => row.classList.remove('staff-print-hidden'));
                filterStaff();
            });

            document.getElementById('exportSelectedStaffButton')?.addEventListener('click', async () => {
                const selected = staffRows.filter((row) => !row.classList.contains('hidden'));
                if (selected.length === 0) return;

                const columnConfig = {
                    total: 'Total Trainings',
                    facilitated: 'Facilitated',
                    participated: 'Participated',
                    organize: 'Organize',
                    speaker: 'Speaker',
                };
                const activeColumns = columnCheckboxes
                    .filter((checkbox) => checkbox.checked)
                    .map((checkbox) => checkbox.dataset.staffColumn);
                const headers = ['Name', ...activeColumns.map((column) => columnConfig[column])];
                const matrix = selected.map((row) => [
                    row.querySelector('td:first-child')?.textContent.trim(),
                    ...activeColumns.map((column) => row.querySelector(`[data-staff-column="${column}"]`)?.textContent.trim()),
                ]);

                await window.StmsExport.downloadExcel(
                    @json($officeCode).toLowerCase() + '-staff-records',
                    @json($officeCode) + ' Staff Records Report',
                    headers,
                    matrix,
                    window.StmsExport.generatedMeta(@json($displayName) + ' — ' + @json($officeCode))
                );
            });

            document.getElementById('coverageExportButton')?.addEventListener('click', async () => {
                const rows = @json($coverage).map((row) => {
                    const status = row.covered === 0 ? 'No coverage' : (row.percent < 25 ? 'Low coverage' : 'Covered');
                    return [row.name, row.covered, row.total, Number(row.percent).toFixed(2) + '%', status];
                });

                await window.StmsExport.downloadExcel(
                    @json($officeCode).toLowerCase() + '-training-category-coverage',
                    'Training Category Coverage Report',
                    ['Category', 'Covered Staff', 'Total Staff', 'Coverage (%)', 'Status'],
                    rows,
                    window.StmsExport.generatedMeta('Scope: ' + @json($officeCode))
                );
            });

            document.getElementById('performersExportButton')?.addEventListener('click', async () => {
                const table = document.getElementById('top-performers-heading')?.closest('article')?.querySelector('table');
                const { headers, rows } = window.StmsExport.tableToMatrix(table);
                await window.StmsExport.downloadExcel(
                    @json($officeCode).toLowerCase() + '-top-performers',
                    @json($officeCode) + ' Top Performers Report',
                    headers,
                    rows,
                    window.StmsExport.generatedMeta('Scope: ' + @json($officeCode))
                );
            });
        });
    </script>
@endpush