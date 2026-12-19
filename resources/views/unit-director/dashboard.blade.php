@extends('layouts.unit-director')

@php
    if (false) {
    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    // Frontend preview data for the Director dashboard (one sample record each).
    $pendingAccounts = [
        ['name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz@example.com', 'office' => 'ACCA'],
    ];

    $upcomingTrainings = [
        [
            'staff' => 'Fernando J. Mercado',
            'training' => 'Disaster Risk Reduction',
            'office' => 'ACCA',
            'role' => 'Facilitator',
            'category' => 'Health and Safety',
            'date' => 'Dec 12, 2026',
        ],
    ];

    $expiringAgreements = [
        ['partner' => 'Ateneo de Zamboanga University', 'office' => 'ACES', 'expires' => 'Jan 15, 2027'],
    ];

    // Staff directory used by the Staff Records panel. One sample staff member per group.
    $staffDirectory = [
        ['name' => 'Beatrice G. Solis', 'office' => 'SDU', 'facilitated' => 0, 'participated' => 0, 'organize' => 2, 'speaker' => 0],
        ['name' => 'Fernando J. Mercado', 'office' => 'ACCA', 'facilitated' => 2, 'participated' => 0, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Mark Anthony S. Joven', 'office' => 'ACES', 'facilitated' => 0, 'participated' => 0, 'organize' => 3, 'speaker' => 0],
        ['name' => 'Jasmine Rose L. Aquino', 'office' => 'ACLG', 'facilitated' => 1, 'participated' => 0, 'organize' => 0, 'speaker' => 1],
        ['name' => 'Joshua Emmanuel R. Cruz', 'office' => 'APC', 'facilitated' => 2, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Allan Christopher M. Torres', 'office' => 'CCES', 'facilitated' => 1, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Hannah Grace L. Navarro', 'office' => 'ALTEC', 'facilitated' => 2, 'participated' => 0, 'organize' => 1, 'speaker' => 0],
    ];

    foreach ($staffDirectory as &$staffMember) {
        $staffMember['total'] = $staffMember['facilitated']
            + $staffMember['participated']
            + $staffMember['organize']
            + $staffMember['speaker'];
    }
    unset($staffMember);

    $officeStaffCounts = collect($staffDirectory)->countBy('office');

    $officeRecords = [
        ['code' => 'ACCA', 'logo' => 'images/offices/ACCA Logo.png', 'trainings' => 52, 'pending' => 1, 'color' => '#F59E0B'],
        ['code' => 'ACES', 'logo' => 'images/offices/ACES Logo.png', 'trainings' => 38, 'pending' => 1, 'color' => '#10B981'],
        ['code' => 'ACLG', 'logo' => 'images/offices/ACLG Logo.png', 'trainings' => 31, 'pending' => 0, 'color' => '#EF4444'],
        ['code' => 'APC', 'logo' => 'images/offices/APC Logo.png', 'trainings' => 44, 'pending' => 1, 'color' => '#06B6D4'],
        ['code' => 'CCES', 'logo' => 'images/offices/CCES Logo.png', 'trainings' => 57, 'pending' => 1, 'color' => '#8B5CF6'],
        ['code' => 'ALTEC', 'logo' => 'images/offices/ALTEC Logo.png', 'trainings' => 35, 'pending' => 0, 'color' => '#F97316'],
    ];

    $sduRecord = ['code' => 'SDU', 'logo' => 'images/offices/SDU Logo.png', 'trainings' => 24, 'pending' => 0, 'color' => '#4318FF'];

    // Cards above the Staff Records panel: Total, SDU, then each office.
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
            'label' => $officeRecord['code'] . ' Staff',
            'code' => $officeRecord['code'],
            'icon' => null,
            'logo' => $officeRecord['logo'],
            'color' => $officeRecord['color'],
            'staff' => $officeStaffCounts->get($officeRecord['code'], 0),
            'trainings' => $officeRecord['trainings'],
            'pending' => $officeRecord['pending'],
        ];
    }

    // Picks white or dark navy text, whichever reads better on the given color.
    // Still used by the office badges inside the modals.
    $onColor = function (string $hex): string {
        $channels = array_map(fn ($part) => hexdec($part) / 255, str_split(ltrim($hex, '#'), 2));
        [$r, $g, $b] = array_map(
            fn ($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4,
            $channels
        );
        $luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;

        $whiteContrast = 1.05 / ($luminance + 0.05);
        $navyContrast = ($luminance + 0.05) / (0.0228 + 0.05);

        return $navyContrast > $whiteContrast ? '#1B2559' : '#FFFFFF';
    };

    $officeColors = collect($officeRecords)
        ->mapWithKeys(fn ($officeRecord) => [$officeRecord['code'] => $officeRecord['color']])
        ->all();
    $officeColors[$sduRecord['code']] = $sduRecord['color'];
    $officeTextColors = array_map($onColor, $officeColors);

    foreach ($staffGroups as &$staffGroup) {
        $staffGroup['logo_url'] = ($staffGroup['logo'] && file_exists(public_path($staffGroup['logo'])))
            ? asset($staffGroup['logo'])
            : null;
    }
    unset($staffGroup);

    $groupLabels = collect($staffGroups)->pluck('label', 'key');

    $coverage = [
        ['name' => 'Environmental Stewardship', 'covered' => 347, 'total' => 402, 'color' => '#3B82F6'],
        ['name' => 'Social Responsibility', 'covered' => 318, 'total' => 402, 'color' => '#10B981'],
        ['name' => 'Professional Development', 'covered' => 291, 'total' => 402, 'color' => '#F59E0B'],
    ];

    foreach ($coverage as &$coverageRow) {
        $coverageRow['percent'] = (int) round($coverageRow['covered'] / $coverageRow['total'] * 100);
    }
    unset($coverageRow);

    $roleBreakdown = [
        ['label' => 'Participant', 'count' => 8, 'color' => '#3B82F6'],
        ['label' => 'Facilitator', 'count' => 6, 'color' => '#10B981'],
        ['label' => 'Organizer', 'count' => 24, 'color' => '#F59E0B'],
        ['label' => 'Speaker', 'count' => 2, 'color' => '#8B5CF6'],
    ];

    $roleTotal = array_sum(array_column($roleBreakdown, 'count'));

    foreach ($roleBreakdown as &$role) {
        $role['percent'] = number_format($role['count'] / $roleTotal * 100, 1) . '%';
        $role['width'] = round($role['count'] / $roleTotal * 100, 1);
    }
    unset($role);

    $pendingCount = count($pendingAccounts);
    $agreementCount = count($expiringAgreements);

    // Needs Attention items. One sample item; the list scrolls once it grows past three.
    $alerts = [
        [
            'id' => 'pendingAlert',
            'level' => 'danger',
            'icon' => 'user-check',
            'modal' => 'requestsModal',
            'title' => $pendingCount . ' account ' . ($pendingCount === 1 ? 'request' : 'requests') . ' waiting',
            'text' => 'New staff registrations need a director decision.',
        ],
    ];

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
        . 'focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20';
    }
@endphp

<!-- Dashboard Content -->
@section('title', 'SDU Director Dashboard | SDU-STMS')

@push('styles')
    @vite('resources/css/unit-director/dashboard.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">

            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-unit-director-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Welcome, SDU Director!
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Monitor real-time staff involvement and pending approvals.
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
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">

        <!-- Summary cards -->
        <section aria-label="Director summary">
            <div class="grid auto-rows-fr grid-cols-1 items-stretch gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($summaryCards as $stat)
                    @php
                        $hasLink = ! empty($stat['url']);
                        $isInteractive = $stat['modal'] || $hasLink;
                        $tag = $stat['modal'] ? 'button' : ($hasLink ? 'a' : 'article');
                    @endphp

                    <{{ $tag }}
                        @if ($stat['modal'])
                            type="button"
                            data-modal-open="{{ $stat['modal'] }}"
                            aria-haspopup="dialog"
                        @elseif ($hasLink)
                            href="{{ $stat['url'] }}"
                        @endif
                        class="summary-card flex h-full min-h-[112px] w-full min-w-0 items-center justify-between gap-2.5 text-left
                               rounded-xl border-[4px] border-[#1A237E] bg-white px-4 py-4 shadow-sm xl:gap-3.5 xl:px-5
                               {{ $isInteractive ? 'cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40' : 'cursor-default' }}"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-white xl:h-10 xl:w-10"
                                style="background-color: {{ $stat['color'] }}"
                            >
                                <i data-lucide="{{ $stat['icon'] }}" class="h-4 w-4 xl:h-5 xl:w-5"></i>
                            </span>

                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold leading-tight text-[#1B2559]">
                                    {{ $stat['prefix'] }}
                                </p>
                                <p class="text-[16px] font-bold leading-tight text-[#1B2559]">
                                    {{ $stat['label'] }}
                                </p>
                                <p
                                    class="mt-0.5 text-[9px] font-bold uppercase leading-tight tracking-wide"
                                    style="color: {{ $stat['sub_color'] }}"
                                >
                                    {{ $stat['sub'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-1.5">
                            <p
                                id="{{ $stat['count_id'] }}"
                                class="text-[28px] font-bold leading-none xl:text-[30px]"
                                style="color: {{ $stat['color'] }}"
                            >{{ $stat['count'] }}</p>
                        </div>
                    </{{ $tag }}>
                @endforeach
            </div>
        </section>

        <!-- Training Role Breakdown and Needs Attention -->
        <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2 lg:items-stretch" aria-label="Training insights">

            <!-- Training Role Breakdown -->
            <article class="rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-sm sm:p-6">
                <div>
                    <div class="min-w-0">
                        <h2 class="text-[22px] font-bold leading-tight text-[#1B2559]">
                            Training Role Breakdown
                        </h2>
                        <p class="mt-1 text-[13px] leading-snug text-slate-500">
                            Use the filters below to view counts and percentages by office or by role.
                        </p>
                    </div>
                </div>

                <div class="mt-9 flex flex-wrap items-center gap-x-3 gap-y-3">
                    <div class="flex min-w-0 items-center gap-2">
                        <label for="breakdownOffice" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Office:</label>
                        <div class="relative min-w-0">
                            <select
                                id="breakdownOffice"
                                class="h-10 w-[140px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-8
                                       sm:w-[155px]
                                       text-[13px] text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="">All SDU</option>
                                @foreach ($officeRecords as $officeRecord)
                                    <option value="{{ $officeRecord['code'] }}">{{ $officeRecord['code'] }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"></i>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center gap-2">
                        <label for="breakdownMode" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Breakdown:</label>
                        <div class="relative min-w-0">
                            <select
                                id="breakdownMode"
                                class="h-10 w-[140px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-8
                                       sm:w-[155px]
                                       text-[13px] text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="role">By Role</option>
                                <option value="category">By Category</option>
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"></i>
                        </div>
                    </div>

                    <div class="flex min-w-0 items-center gap-2">
                        <label for="breakdownCategory" class="shrink-0 text-[13px] font-bold text-[#1B2559]">Category:</label>
                        <div class="relative min-w-0">
                            <select
                                id="breakdownCategory"
                                class="h-10 w-[200px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-8
                                       sm:w-[275px]
                                       text-[13px] text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="">All Categories</option>
                                @foreach ($coverage as $category)
                                    <option value="{{ $category['name'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"></i>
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
                    Items that need a director decision or follow-up.
                </p>

                {{-- Keep the list compact; it scrolls when alerts exceed the available height. --}}
                <div class="dashboard-scroll mt-4 min-h-[120px] flex-1 space-y-2 overflow-y-auto overscroll-contain pr-1" tabindex="0" role="region" aria-label="Needs attention alerts">
                    @foreach ($alerts as $alert)
                        @php $isDanger = $alert['level'] === 'danger'; @endphp

                        <button
                            type="button"
                            data-alert
                            @if ($alert['id']) id="{{ $alert['id'] }}" @endif
                            @if ($alert['modal']) data-modal-open="{{ $alert['modal'] }}" aria-haspopup="dialog" @endif
                            @class([
                                'flex w-full items-center gap-3 rounded-lg border-l-4 px-3 py-3 text-left transition',
                                'border-[#EF4444] bg-[#FEE2E2] hover:bg-[#FECACA]' => $isDanger,
                                'border-[#F59E0B] bg-[#FEF3C7] hover:bg-[#FDE68A]' => ! $isDanger,
                                'hidden' => $alert['id'] === 'pendingAlert' && $pendingCount === 0,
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
                                <span
                                    @if ($alert['id']) id="{{ $alert['id'] }}Title" @endif
                                    @class([
                                        'block text-[12px] font-bold leading-tight',
                                        'text-[#B91C1C]' => $isDanger,
                                        'text-[#92400E]' => ! $isDanger,
                                    ])
                                >{{ $alert['title'] }}</span>
                                <span @class([
                                    'mt-0.5 block text-[11px] leading-snug',
                                    'text-[#7F1D1D]' => $isDanger,
                                    'text-[#78350F]' => ! $isDanger,
                                ])>{{ $alert['text'] }}</span>
                            </span>

                            @if ($alert['modal'])
                                <i data-lucide="chevron-right" class="h-4 w-4 shrink-0 text-slate-500" aria-hidden="true"></i>
                            @endif
                        </button>
                    @endforeach

                    <div id="alertsEmpty"
                         class="{{ $pendingCount === 0 ? 'flex' : 'hidden' }} min-h-[120px] flex-col items-center justify-center gap-2 text-center">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#D1FAE5] text-[#047857]">
                            <i data-lucide="check" class="h-5 w-5" aria-hidden="true"></i>
                        </span>
                        <p class="text-[13px] font-bold text-[#1B2559]">You're all caught up</p>
                        <p class="text-[11px] text-slate-500">Nothing needs your attention right now.</p>
                    </div>
                </div>
            </article>
        </section>

        <!-- Office Staff Overview -->
        <section class="mt-6" aria-labelledby="office-overview-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="office-overview-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Office Staff Overview
                    </h2>
                    <p class="mt-1 text-xs leading-snug text-slate-500">
                        Select a card to see its staff records below.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E0E7FF] px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-[#1A237E]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#10B981]"></span>
                    {{ count($officeRecords) }} Offices
                </span>
            </div>

            <!-- Staff group cards: Total, SDU, then each office -->
            <div class="mt-4 grid auto-rows-fr grid-cols-1 items-stretch gap-4 sm:grid-cols-2 xl:grid-cols-[minmax(120px,1fr)_minmax(120px,1fr)_repeat(3,minmax(0,2fr))]">
                @foreach ($staffGroups as $group)
                    <article
                        role="button"
                        tabindex="0"
                        data-staff-group="{{ $group['key'] }}"
                        aria-pressed="false"
                        aria-controls="staffRecordsPanel"
                        aria-label="Show {{ $group['label'] }} records"
                        class="staff-card @container flex min-h-[132px] min-w-0 cursor-pointer items-center rounded-xl py-4
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40
                               {{ in_array($group['key'], ['total', 'SDU'], true) ? 'flex-col justify-center gap-2 px-3 text-center' : 'justify-between gap-3 px-4 text-left' }}
                               {{ $group['key'] === 'total' ? 'col-span-full sm:col-span-1 xl:row-span-2' : '' }}
                               {{ $group['key'] === 'SDU' ? 'xl:row-span-2' : '' }}"
                        style="--card-color: {{ $group['color'] }}"
                    >
                        @if (in_array($group['key'], ['total', 'SDU'], true))
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white p-2 ring-1 ring-black/5">
                                @if ($group['logo_url'])
                                    <img
                                        src="{{ $group['logo_url'] }}"
                                        alt="{{ $group['code'] }} logo"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                @elseif ($group['icon'])
                                    <i data-lucide="{{ $group['icon'] }}" class="h-6 w-6 text-[#1A237E]" aria-hidden="true"></i>
                                @else
                                    <span class="text-[10px] font-bold text-[#1A237E]">{{ $group['code'] }}</span>
                                @endif
                            </span>
                            <span class="text-[20px] font-bold uppercase leading-tight tracking-wide">
                                {{ $group['label'] }}
                            </span>
                            <span class="text-[32px] font-bold leading-none">{{ $group['staff'] }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[15px] font-semibold opacity-80">
                                <i data-lucide="graduation-cap" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                {{ $group['trainings'] }} trainings
                            </span>
                        @else
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white p-2 ring-1 ring-black/5">
                                @if ($group['logo_url'])
                                    <img
                                        src="{{ $group['logo_url'] }}"
                                        alt="{{ $group['code'] }} logo"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                @elseif ($group['icon'])
                                    <i data-lucide="{{ $group['icon'] }}" class="h-6 w-6 text-[#1A237E]" aria-hidden="true"></i>
                                @else
                                    <span class="text-[11px] font-bold text-[#1A237E]">{{ $group['code'] }}</span>
                                @endif
                            </span>

                            <span class="min-w-0 flex-1">
                                <span class="block text-[20px] font-bold uppercase leading-tight tracking-wide">
                                    {{ $group['label'] }}
                                </span>
                                <span class="mt-2 inline-flex items-center gap-1.5 text-[15px] font-semibold opacity-80">
                                    <i data-lucide="graduation-cap" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    {{ $group['trainings'] }} trainings
                                </span>
                            </span>
                            <span data-staff-number class="shrink-0 text-[30px] font-bold leading-none @min-[170px]:pr-3">{{ $group['staff'] }}</span>
                        @endif
                    </article>
                @endforeach
            </div>

            <!-- Staff records for the selected card -->
            <article
                id="staffRecordsPanel"
                class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
                aria-labelledby="staffRecordsTitle"
                aria-live="polite"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 id="staffRecordsTitle" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        {{ $groupLabels['total'] }} Records
                    </h2>

                    <div class="no-print flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            data-staff-records-print
                            aria-expanded="false"
                            aria-controls="staffPrintOptions"
                            class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Export / Print
                        </button>

                        <div class="relative">
                            <label for="staffRecordsSearch" class="sr-only">Search staff by name</label>
                            <i
                                data-lucide="search"
                                class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                aria-hidden="true"
                            ></i>
                            <input
                                type="search"
                                id="staffRecordsSearch"
                                placeholder="Search staff by name..."
                                class="h-9 w-[200px] max-w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-[11px]
                                       text-[#1B2559] shadow-sm transition placeholder:text-slate-400
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                        </div>
                    </div>
                </div>

                <!-- Print / export options (shown when Export / Print is clicked) -->
                <div
                    id="staffPrintOptions"
                    class="no-print mt-4 hidden rounded-xl border border-slate-200 bg-[#F8FAFC] p-4"
                >
                    <fieldset>
                        <legend class="sr-only">Columns to include</legend>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                            @foreach ([
                                'total' => 'Total Trainings',
                                'facilitated' => 'Facilitated',
                                'participated' => 'Participated',
                                'organize' => 'Organized',
                                'speaker' => 'Speaker',
                            ] as $columnKey => $columnLabel)
                                <label class="flex cursor-pointer items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                                    <input
                                        type="checkbox"
                                        name="exportColumns"
                                        value="{{ $columnKey }}"
                                        checked
                                        class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#4318FF]"
                                    >
                                    {{ $columnLabel }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            data-staff-print-all
                            class="inline-flex h-9 items-center justify-center rounded-lg bg-[#10B981] px-4 text-[11px] font-bold
                                   text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            Print All
                        </button>

                        <button
                            type="button"
                            data-staff-print-selected
                            class="inline-flex h-9 items-center justify-center rounded-lg bg-[#10B981] px-4 text-[11px] font-bold
                                   text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40
                                   disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-[#10B981]"
                        >
                            Print Selected
                        </button>

                        <button
                            type="button"
                            data-staff-export-selected
                            class="inline-flex h-9 items-center justify-center rounded-lg bg-[#10B981] px-4 text-[11px] font-bold
                                   text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40
                                   disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-[#10B981]"
                        >
                            Export Selected
                        </button>

                        <p id="staffPrintHint" class="hidden text-[11px] font-semibold text-slate-500">
                            Select at least one column to print or export.
                        </p>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                    <div class="staff-records-scroll dashboard-scroll max-h-[280px] overflow-y-auto">
                        <table class="w-full min-w-[820px] border-collapse text-center">
                            <thead>
                                <tr>
                                    <th scope="col" data-col="name" class="sticky top-0 z-10 w-[30%] bg-[#F4F7FE] px-3 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                    <th scope="col" data-col="total" class="sticky top-0 z-10 bg-[#F4F7FE] px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                    <th scope="col" data-col="facilitated" class="sticky top-0 z-10 bg-[#F4F7FE] px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                    <th scope="col" data-col="participated" class="sticky top-0 z-10 bg-[#F4F7FE] px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                    <th scope="col" data-col="organize" class="sticky top-0 z-10 bg-[#F4F7FE] px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organize</th>
                                    <th scope="col" data-col="speaker" class="sticky top-0 z-10 bg-[#F4F7FE] px-3 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                </tr>
                            </thead>

                            <tbody id="staffRecordsBody">
                                @foreach ($staffDirectory as $staffMember)
                                    <tr
                                        data-office="{{ $staffMember['office'] }}"
                                        data-name="{{ strtolower($staffMember['name']) }}"
                                        class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]"
                                    >
                                        <td data-col="name" class="px-3 py-3 text-left text-[13px] font-bold text-[#1B2559]">
                                            {{ $staffMember['name'] }}
                                        </td>
                                        <td data-col="total" class="px-3 py-3 text-[13px] font-bold text-[#1B2559]">{{ $staffMember['total'] }}</td>
                                        <td data-col="facilitated" class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $staffMember['facilitated'] }}</td>
                                        <td data-col="participated" class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $staffMember['participated'] }}</td>
                                        <td data-col="organize" class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $staffMember['organize'] }}</td>
                                        <td data-col="speaker" class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $staffMember['speaker'] }}</td>
                                    </tr>
                                @endforeach

                                <tr id="staffRecordsEmpty" class="hidden">
                                    <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                        No staff found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
                            SDU-wide competency coverage for the selected academic year.
                        </p>
                    </div>

                    <div class="no-print flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <label for="coverageOffice" class="sr-only">Office</label>
                            <select
                                id="coverageOffice"
                                class="h-9 w-[125px] max-w-full appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="">All Offices</option>
                                @foreach ($officeRecords as $officeRecord)
                                    <option value="{{ $officeRecord['code'] }}">{{ $officeRecord['code'] }}</option>
                                @endforeach
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>

                        <button
                            type="button"
                            data-coverage-export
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
    </main>

    {{-- ========== Pending Account Registrations modal ========== --}}
    <div id="requestsModal" data-modal role="dialog" aria-modal="true" aria-labelledby="requestsModalTitle"
         class="no-print fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4">
        <div class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-4xl overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700">
                        <i data-lucide="user-round-plus" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="requestsModalTitle" class="text-[18px] font-bold text-[#1B2559]">Pending Account Registrations</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button"
                       class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]">
                        <i data-lucide="history" class="h-4 w-4" aria-hidden="true"></i>
                        View Detailed History
                    </button>
                    <button type="button" data-modal-close aria-label="Close"
                            class="flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559] transition hover:bg-slate-100">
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
                        <tbody id="requestsTableBody">
                            @foreach ($pendingAccounts as $account)
                                <tr data-request-row data-id="{{ $account['id'] }}" data-name="{{ $account['name'] }}" class="border-t border-slate-200">
                                    <td class="whitespace-nowrap px-3 py-3 align-middle text-[13px] font-bold text-[#1B2559]">{{ $account['name'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle text-[13px] text-[#1B2559]">{{ $account['email'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle">
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-1 text-[10px] font-bold"
                                              style="background-color: {{ $officeColors[$account['office']] ?? '#64748B' }}; color: {{ $officeTextColors[$account['office']] ?? '#FFFFFF' }}">
                                            {{ $account['office'] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 align-middle">
                                        <button type="button" data-request-approve
                                                class="inline-flex h-8 items-center gap-1 rounded-lg bg-[#10B981] px-3 text-[11px] font-bold text-white transition hover:bg-[#059669]">
                                            <i data-lucide="user-check" class="h-3.5 w-3.5" aria-hidden="true"></i>Approve
                                        </button>
                                        <button type="button" data-request-reject
                                                class="ml-1 inline-flex h-8 items-center gap-1 rounded-lg bg-[#EF4444] px-3 text-[11px] font-bold text-white transition hover:bg-[#DC2626]">
                                            <i data-lucide="user-x" class="h-3.5 w-3.5" aria-hidden="true"></i>Reject
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="requestsEmpty" class="{{ $pendingCount ? 'hidden' : '' }}">
                                <td colspan="4" class="px-4 py-8 text-center text-[13px] text-slate-500">No pending account requests.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Approve confirmation --}}
    <div id="approveModal" data-modal role="dialog" aria-modal="true" aria-labelledby="approveModalTitle"
         class="no-print fixed inset-0 z-[60] hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4">
        <div class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-md overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-6 text-center shadow-2xl">
            <h3 id="approveModalTitle" class="flex items-center justify-center gap-2 text-[18px] font-bold text-[#1B2559]">
                <i data-lucide="user-check" class="h-5 w-5 text-[#10B981]" aria-hidden="true"></i>
                Approve Account?
            </h3>
            <p class="mt-3 text-[13px] text-[#1B2559]">Grant access to <strong id="approveTargetName"></strong>?</p>
            <div class="mt-5 flex justify-center gap-2">
                <button type="button" id="confirmApproveBtn"
                        class="h-9 rounded-lg bg-[#10B981] px-4 text-[11px] font-bold text-white transition hover:bg-[#059669]">Confirm Approval</button>
                <button type="button" data-modal-close
                        class="h-9 rounded-lg bg-[#707EAE] px-4 text-[11px] font-bold text-white transition hover:bg-[#5d6a99]">Cancel</button>
            </div>
        </div>
    </div>

    {{-- Reject with reason --}}
    <div id="rejectModal" data-modal role="dialog" aria-modal="true" aria-labelledby="rejectModalTitle"
         class="no-print fixed inset-0 z-[60] hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4">
        <div class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-lg overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-2xl">
            <h3 id="rejectModalTitle" class="flex items-center justify-center gap-2 text-center text-[18px] font-bold text-[#EF4444]">
                <i data-lucide="user-round-x" class="h-5 w-5" aria-hidden="true"></i>
                Reject Account Request
            </h3>
            <p class="mt-3 text-center text-[13px] text-[#1B2559]">Denying access for <strong id="rejectTargetName"></strong>.</p>

            <label for="rejectionReasonInput" class="mt-4 block text-xs font-bold text-[#1B2559]">Reason for Rejection:</label>
            <textarea id="rejectionReasonInput" rows="4" placeholder="e.g., Typo in email, Not a registered staff..."
                      class="mt-2 w-full resize-none rounded-lg border border-slate-300 p-3 text-[13px] text-[#1B2559]
                             focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"></textarea>
            <p id="rejectError" class="mt-1 hidden text-[11px] font-semibold text-[#EF4444]">Please provide a reason for rejection.</p>

            <div class="mt-5 flex justify-center gap-2">
                <button type="button" id="confirmRejectBtn"
                        class="h-9 rounded-lg bg-[#EF4444] px-4 text-[11px] font-bold text-white transition hover:bg-[#DC2626]">Submit Rejection</button>
                <button type="button" data-modal-close
                        class="h-9 rounded-lg bg-[#707EAE] px-4 text-[11px] font-bold text-white transition hover:bg-[#5d6a99]">Cancel</button>
            </div>
        </div>
    </div>

    {{-- ========== Upcoming Trainings modal ========== --}}
    <div id="trainingsModal" data-modal role="dialog" aria-modal="true" aria-labelledby="trainingsModalTitle"
         class="no-print fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto overscroll-contain bg-black/60 p-4">
        <div class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-5xl overflow-y-auto overscroll-contain rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-700">
                        <i data-lucide="calendar-clock" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="trainingsModalTitle" class="text-[18px] font-bold text-[#1B2559]">Upcoming Trainings</h2>
                </div>
                <button type="button" data-modal-close aria-label="Close"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559] transition hover:bg-slate-100">
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                </button>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <label for="trainingSearch" class="sr-only">Search by name</label>
                <input type="search" id="trainingSearch" placeholder="Search by name..."
                       class="h-9 min-w-[180px] flex-1 rounded-lg border border-slate-300 bg-white px-3 text-[11px] text-[#1B2559] shadow-sm
                              placeholder:text-slate-400 focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20">

                <select id="trainingOfficeFilter" aria-label="Office" class="{{ $filterClass }}">
                    <option value="">All Offices</option>
                    <option value="SDU">SDU</option>
                    @foreach ($officeRecords as $officeRecord)
                        <option value="{{ $officeRecord['code'] }}">{{ $officeRecord['code'] }}</option>
                    @endforeach
                </select>

                <select id="trainingRoleFilter" aria-label="Role" class="{{ $filterClass }}">
                    <option value="">All Roles</option>
                    @foreach ($roleBreakdown as $role)
                        <option value="{{ $role['label'] }}">{{ $role['label'] }}</option>
                    @endforeach
                </select>

                <select id="trainingCategoryFilter" aria-label="Category" class="{{ $filterClass }}">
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
                        <tbody id="trainingsTableBody">
                            @foreach ($upcomingTrainings as $training)
                                <tr data-training-row
                                    data-search="{{ strtolower($training['staff'] . ' ' . $training['training']) }}"
                                    data-office="{{ $training['office'] }}"
                                    data-role="{{ $training['role'] }}"
                                    data-category="{{ $training['category'] }}"
                                    class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]">
                                    <td class="px-3 py-3 text-[13px] font-bold text-[#1B2559]">{{ $training['staff'] }}</td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['training'] }}</td>
                                    <td class="px-3 py-3">
                                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold"
                                              style="background-color: {{ $officeColors[$training['office']] ?? '#64748B' }}; color: {{ $officeTextColors[$training['office']] ?? '#FFFFFF' }}">
                                            {{ $training['office'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['role'] }}</td>
                                    <td class="px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['category'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[13px] text-[#1B2559]">{{ $training['date'] }}</td>
                                </tr>
                            @endforeach
                            <tr id="trainingsEmpty" class="hidden">
                                <td colspan="6" class="px-4 py-8 text-center text-[13px] text-slate-500">No upcoming trainings found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Small status message --}}
    <div id="dashToast" role="status" aria-live="polite"
         class="no-print pointer-events-none fixed bottom-6 left-1/2 z-[70] hidden -translate-x-1/2 rounded-lg bg-[#1B2559] px-4 py-2 text-[12px] font-bold text-white shadow-lg"></div>
@endsection

@push('scripts')
    {{-- Coverage CSV export --}}
    <script>
        (() => {
            const exportButton = document.querySelector('[data-coverage-export]');
            const rows = @json($coverage);

            if (!exportButton) return;

            exportButton.addEventListener('click', () => {
                const escapeValue = (value) => `"${String(value).replaceAll('"', '""')}"`;
                const csvRows = [
                    ['Category', 'Covered', 'Total', 'Coverage %'],
                    ...rows.map((row) => [row.name, row.covered, row.total, row.percent]),
                ];

                const csv = csvRows.map((row) => row.map(escapeValue).join(',')).join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'training-category-coverage.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });
        })();
    </script>

    {{-- Staff records panel --}}
    <script>
        (() => {
            const panel = document.getElementById('staffRecordsPanel');
            const tiles = [...document.querySelectorAll('[data-staff-group]')];

            if (!panel || tiles.length === 0) return;

            const labels = @json($groupLabels);
            const title = document.getElementById('staffRecordsTitle');
            const search = document.getElementById('staffRecordsSearch');
            const printButton = panel.querySelector('[data-staff-records-print]');
            const emptyRow = document.getElementById('staffRecordsEmpty');
            const rows = [...panel.querySelectorAll('#staffRecordsBody tr[data-office]')];

            let activeGroup = null;

            const render = () => {
                if (!activeGroup) return;

                const query = search.value.trim().toLowerCase();
                let visible = 0;

                rows.forEach((row) => {
                    const matchesGroup = activeGroup === 'total' || row.dataset.office === activeGroup;
                    const matchesQuery = query === '' || row.dataset.name.includes(query);
                    const show = matchesGroup && matchesQuery;

                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });

                emptyRow.classList.toggle('hidden', visible !== 0);
                title.textContent = `${labels[activeGroup] ?? activeGroup} Records`;
            };

            const select = (tile) => {
                const group = tile.dataset.staffGroup;
                activeGroup = activeGroup === group ? null : group;
                search.value = '';

                tiles.forEach((item) => {
                    const active = activeGroup !== null && item.dataset.staffGroup === activeGroup;

                    item.setAttribute('aria-pressed', String(active));

                    const link = item.querySelector('[data-tile-link]');
                    if (link) link.textContent = active ? 'Showing below' : 'View staff records';
                });

                if (activeGroup === null) {
                    panel.classList.add('hidden');
                    return;
                }

                panel.classList.remove('hidden');
                render();
            };

            tiles.forEach((tile) => {
                tile.addEventListener('click', () => select(tile));
                tile.addEventListener('keydown', (event) => {
                    if (event.key !== 'Enter' && event.key !== ' ') return;

                    event.preventDefault();
                    select(tile);
                });
            });

            search.addEventListener('input', render);

            const optionsPanel = document.getElementById('staffPrintOptions');
            const table = panel.querySelector('table');
            const columnChecks = [...optionsPanel.querySelectorAll('input[name="exportColumns"]')];
            const printAllButton = optionsPanel.querySelector('[data-staff-print-all]');
            const printSelectedButton = optionsPanel.querySelector('[data-staff-print-selected]');
            const exportSelectedButton = optionsPanel.querySelector('[data-staff-export-selected]');
            const printHint = document.getElementById('staffPrintHint');

            const selectedColumns = () => columnChecks.filter((box) => box.checked).map((box) => box.value);
            const keepColumn = (cell, keep) => cell.dataset.col === 'name' || keep.includes(cell.dataset.col);

            const syncOptionButtons = () => {
                const none = selectedColumns().length === 0;

                printSelectedButton.disabled = none;
                exportSelectedButton.disabled = none;
                printHint.classList.toggle('hidden', !none);
            };

            // Export / Print opens or closes the options bar above the table.
            printButton?.addEventListener('click', () => {
                const open = optionsPanel.classList.toggle('hidden') === false;

                printButton.setAttribute('aria-expanded', String(open));
            });

            columnChecks.forEach((box) => box.addEventListener('change', syncOptionButtons));

            // Hide unchecked columns only while the print dialog is open, then restore them.
            const printColumns = (keep) => {
                const cells = [...table.querySelectorAll('[data-col]')];

                cells.forEach((cell) => {
                    if (!keepColumn(cell, keep)) cell.classList.add('col-off');
                });

                const restore = () => {
                    cells.forEach((cell) => cell.classList.remove('col-off'));
                    window.removeEventListener('afterprint', restore);
                };

                window.addEventListener('afterprint', restore);
                window.print();
            };

            const exportColumns = (keep) => {
                const escapeValue = (value) => `"${String(value).replaceAll('"', '""')}"`;
                const headers = [...table.querySelectorAll('thead th')].filter((cell) => keepColumn(cell, keep));
                const visibleRows = rows.filter((row) => !row.classList.contains('hidden'));

                const lines = [
                    headers.map((cell) => escapeValue(cell.textContent.trim())).join(','),
                    ...visibleRows.map((row) => [...row.querySelectorAll('td[data-col]')]
                        .filter((cell) => keepColumn(cell, keep))
                        .map((cell) => escapeValue(cell.textContent.trim()))
                        .join(',')),
                ];

                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                const slug = activeGroup === 'total' ? 'total-staff' : activeGroup.toLowerCase();

                link.href = url;
                link.download = `${slug}-staff-records.csv`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            };

            printAllButton.addEventListener('click', () => printColumns(columnChecks.map((box) => box.value)));
            printSelectedButton.addEventListener('click', () => printColumns(selectedColumns()));
            exportSelectedButton.addEventListener('click', () => exportColumns(selectedColumns()));

            syncOptionButtons();

        })();
    </script>

    {{-- Modals: pending accounts + upcoming trainings (frontend only) --}}
    <script>
        (() => {
            const modals = [...document.querySelectorAll('[data-modal]')];
            const toast = document.getElementById('dashToast');
            let toastTimer;
            let bodyScrollY = 0;
            let bodyStyleSnapshot = null;

            const lockBodyScroll = () => {
                if (bodyStyleSnapshot) return;

                bodyScrollY = window.scrollY;
                bodyStyleSnapshot = {
                    position: document.body.style.position,
                    top: document.body.style.top,
                    left: document.body.style.left,
                    width: document.body.style.width,
                    paddingRight: document.body.style.paddingRight,
                    scrollBehavior: document.documentElement.style.scrollBehavior,
                    hadOverflowHidden: document.body.classList.contains('overflow-hidden'),
                };

                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.position = 'fixed';
                document.body.style.top = `-${bodyScrollY}px`;
                document.body.style.left = '0';
                document.body.style.width = '100%';
                if (scrollbarWidth > 0) {
                    document.body.style.paddingRight = `${scrollbarWidth}px`;
                }
                document.body.classList.add('overflow-hidden');
            };

            const unlockBodyScroll = () => {
                if (!bodyStyleSnapshot) return;

                const originalStyles = bodyStyleSnapshot;
                bodyStyleSnapshot = null;

                document.body.style.position = originalStyles.position;
                document.body.style.top = originalStyles.top;
                document.body.style.left = originalStyles.left;
                document.body.style.width = originalStyles.width;
                document.body.style.paddingRight = originalStyles.paddingRight;
                document.documentElement.style.scrollBehavior = 'auto';

                if (!originalStyles.hadOverflowHidden) {
                    document.body.classList.remove('overflow-hidden');
                }

                window.scrollTo(0, bodyScrollY);
                document.documentElement.style.scrollBehavior = originalStyles.scrollBehavior;
            };

            const showToast = (message) => {
                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 2500);
            };

            const openModal = (id) => {
                const modal = document.getElementById(id);
                if (!modal) return;
                lockBodyScroll();
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            const closeModal = (modal) => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (!modals.some((m) => !m.classList.contains('hidden'))) {
                    unlockBodyScroll();
                }
            };

            document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
                trigger.addEventListener('click', () => openModal(trigger.dataset.modalOpen));
            });

            modals.forEach((modal) => {
                modal.querySelectorAll('[data-modal-close]').forEach((btn) =>
                    btn.addEventListener('click', () => closeModal(modal)));

                // Click on the dark backdrop
                modal.addEventListener('mousedown', (event) => {
                    if (event.target === modal) closeModal(modal);
                });
            });

            // Escape closes the top-most open modal (sub-modals sit above the main ones)
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                const open = modals.filter((m) => !m.classList.contains('hidden'));
                const top = open.find((m) => m.id === 'approveModal' || m.id === 'rejectModal') ?? open[0];
                if (top) closeModal(top);
            });

            /* ---------- Pending account requests ---------- */
            const requestsBody = document.getElementById('requestsTableBody');
            const requestsEmpty = document.getElementById('requestsEmpty');
            const accountsCount = document.getElementById('countAccounts');
            const pendingAlert = document.getElementById('pendingAlert');
            const pendingAlertTitle = document.getElementById('pendingAlertTitle');
            const approveModal = document.getElementById('approveModal');
            const rejectModal = document.getElementById('rejectModal');
            const reasonInput = document.getElementById('rejectionReasonInput');
            const reasonError = document.getElementById('rejectError');
            let activeRow = null;

            const removeActiveRow = () => {
                activeRow?.remove();
                activeRow = null;

                const remaining = requestsBody.querySelectorAll('[data-request-row]').length;

                accountsCount.textContent = remaining;
                requestsEmpty.classList.toggle('hidden', remaining !== 0);

                // Keep the "Needs Attention" alert in sync with the list.
                if (pendingAlert) {
                    pendingAlert.classList.toggle('hidden', remaining === 0);
                    pendingAlertTitle.textContent =
                        `${remaining} account ${remaining === 1 ? 'request' : 'requests'} waiting`;
                }

                // Show the "all caught up" message when no alert is left.
                const alertsEmpty = document.getElementById('alertsEmpty');
                const anyAlert = [...document.querySelectorAll('[data-alert]')]
                    .some((alert) => !alert.classList.contains('hidden'));

                alertsEmpty?.classList.toggle('hidden', anyAlert);
                alertsEmpty?.classList.toggle('flex', !anyAlert);
            };

            requestsBody.addEventListener('click', (event) => {
                const row = event.target.closest('[data-request-row]');
                if (!row) return;

                if (event.target.closest('[data-request-approve]')) {
                    activeRow = row;
                    document.getElementById('approveTargetName').textContent = row.dataset.name;
                    openModal('approveModal');
                } else if (event.target.closest('[data-request-reject]')) {
                    activeRow = row;
                    document.getElementById('rejectTargetName').textContent = row.dataset.name;
                    reasonInput.value = '';
                    reasonError.classList.add('hidden');
                    openModal('rejectModal');
                }
            });

            const csrfToken = @json(csrf_token());
            const approveUrlTemplate = @json(route('unit-director.accounts.approve', ['account' => '__ID__']));
            const rejectUrlTemplate = @json(route('unit-director.accounts.reject', ['account' => '__ID__']));

            document.getElementById('confirmApproveBtn').addEventListener('click', async () => {
                if (!activeRow) return;

                try {
                    const response = await fetch(approveUrlTemplate.replace('__ID__', activeRow.dataset.id), {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to approve account.');
                        return;
                    }
                    removeActiveRow();
                    closeModal(approveModal);
                    showToast(data.message || 'Account approved.');
                } catch (error) {
                    showToast('Unable to approve account.');
                }
            });

            document.getElementById('confirmRejectBtn').addEventListener('click', async () => {
                if (reasonInput.value.trim() === '') {
                    reasonError.classList.remove('hidden');
                    reasonInput.focus();
                    return;
                }
                if (!activeRow) return;

                try {
                    const response = await fetch(rejectUrlTemplate.replace('__ID__', activeRow.dataset.id), {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            reason: 'Other',
                            notes: reasonInput.value.trim(),
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to reject request.');
                        return;
                    }
                    removeActiveRow();
                    closeModal(rejectModal);
                    showToast(data.message || 'Request rejected.');
                } catch (error) {
                    showToast('Unable to reject request.');
                }
            });

            reasonInput.addEventListener('input', () => reasonError.classList.add('hidden'));

            /* ---------- Upcoming trainings filters ---------- */
            const trainingRows = [...document.querySelectorAll('[data-training-row]')];
            const trainingsEmpty = document.getElementById('trainingsEmpty');
            const trainingSearch = document.getElementById('trainingSearch');
            const officeFilter = document.getElementById('trainingOfficeFilter');
            const roleFilter = document.getElementById('trainingRoleFilter');
            const categoryFilter = document.getElementById('trainingCategoryFilter');

            const filterTrainings = () => {
                const query = trainingSearch.value.trim().toLowerCase();
                let visible = 0;

                trainingRows.forEach((row) => {
                    const show =
                        (query === '' || row.dataset.search.includes(query)) &&
                        (officeFilter.value === '' || row.dataset.office === officeFilter.value) &&
                        (roleFilter.value === '' || row.dataset.role === roleFilter.value) &&
                        (categoryFilter.value === '' || row.dataset.category === categoryFilter.value);

                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });

                trainingsEmpty.classList.toggle('hidden', visible !== 0);
            };

            trainingSearch.addEventListener('input', filterTrainings);
            [officeFilter, roleFilter, categoryFilter].forEach((el) => el.addEventListener('change', filterTrainings));
        })();
    </script>
@endpush