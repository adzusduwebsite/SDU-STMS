@extends('layouts.unit-director')

@php
    if (false) {
    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    $trainingPool = [
        ['title' => 'Livelihood Program Design Workshop', 'category' => 'Peace Education & Advocacy', 'nature' => 'External', 'scope' => 'Regional', 'venue' => 'Community Learning Center'],
        ['title' => 'Leadership for Multi-Center Teams', 'category' => 'Cultural Heritage & Arts', 'nature' => 'Internal', 'scope' => 'Regional', 'venue' => 'Community Learning Center'],
    ];

    $trainingRoles = ['Documenter', 'Organizer', 'Facilitator', 'Participant', 'Speaker'];

    // Frontend preview data for the Director directories.
    // Each event is [index in $trainingPool, ISO date, participation role].
    $offices = [
        [
            'code' => 'ACCA',
            'logo' => 'images/offices/ACCA Logo.png',
            'color' => '#F59E0B',
            'head' => 'Fernando J. Mercado',
            'staff' => [
                [
                    'name' => 'Fernando J. Mercado',
                    'role' => 'Office Head',
                    'events' => [
                        [0, '2025-09-24', 'Organizer'],
                        [1, '2026-02-05', 'Documenter'],
                    ],
                ],
            ],
        ],
        [
            'code' => 'ACES',
            'logo' => 'images/offices/ACES Logo.png',
            'color' => '#10B981',
            'head' => 'Mark Anthony S. Joven',
            'staff' => [
                [
                    'name' => 'Mark Anthony S. Joven',
                    'role' => 'Office Head',
                    'events' => [
                        [0, '2025-10-08', 'Participant'],
                        [1, '2026-01-22', 'Speaker'],
                    ],
                ],
            ],
        ],
        [
            'code' => 'ACLG',
            'logo' => 'images/offices/ACLG Logo.png',
            'color' => '#EF4444',
            'head' => 'Jasmine Rose L. Aquino',
            'staff' => [],
        ],
        [
            'code' => 'APC',
            'logo' => 'images/offices/APC Logo.png',
            'color' => '#06B6D4',
            'head' => 'Joshua Emmanuel R. Cruz',
            'staff' => [],
        ],
        [
            'code' => 'CCES',
            'logo' => 'images/offices/CCES Logo.png',
            'color' => '#8B5CF6',
            'head' => 'Allan Christopher M. Torres',
            'staff' => [],
        ],
        [
            'code' => 'ALTEC',
            'logo' => 'images/offices/ALTEC Logo.png',
            'color' => '#F97316',
            'head' => 'Michael Angelo G. Perez',
            'staff' => [],
        ],
    ];

    // Expand each staff member's events and work out the role counts.
    foreach ($offices as $officeIndex => $office) {
        $officeTrainings = [];

        foreach ($office['staff'] as $staffIndex => $staffMember) {
            $events = [];

            foreach ($staffMember['events'] as [$poolIndex, $isoDate, $eventRole]) {
                $pool = $trainingPool[$poolIndex];

                $events[] = $pool + [
                    'date' => $isoDate,
                    'dateLabel' => \Illuminate\Support\Carbon::parse($isoDate)->format('M j, Y'),
                    'role' => $eventRole,
                    'certificates' => [preg_replace('/[^A-Za-z0-9]+/', '_', $pool['title']) . '_Proof_1_Certificate.pdf'],
                ];
            }

            $roleCounts = array_count_values(array_column($events, 'role'));

            $staffMember['events'] = $events;
            $staffMember['total'] = count($events);
            $staffMember['facilitated'] = $roleCounts['Facilitator'] ?? 0;
            $staffMember['participated'] = $roleCounts['Participant'] ?? 0;
            $staffMember['organized'] = $roleCounts['Organizer'] ?? 0;
            $staffMember['speaker'] = $roleCounts['Speaker'] ?? 0;

            foreach ($events as $event) {
                $officeTrainings[] = $event + ['staff' => $staffMember['name']];
            }

            $office['staff'][$staffIndex] = $staffMember;
        }

        $office['trainings'] = $officeTrainings;
        $offices[$officeIndex] = $office;
    }
    }
@endphp

@section('title', 'Directories | SDU-STMS')

@push('styles')
    @vite('resources/css/unit-director/directories.css')

    <style>
        /* Joined trainings: custom caret instead of the browser's triangle */
        .joined-caret {
            display: inline-block;
            transition: transform 150ms ease;
        }

        details[open] > summary .joined-caret {
            transform: rotate(90deg);
        }

        details > summary::-webkit-details-marker {
            display: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .joined-caret {
                transition: none;
            }
        }

        /* Printing a single staff record: hide everything except the staff detail card */
        @media print {
            body.print-staff * {
                visibility: hidden;
            }

            body.print-staff #staffDetailCard,
            body.print-staff #staffDetailCard *,
            body.print-staff #stmsPrintLetterhead,
            body.print-staff #stmsPrintLetterhead * {
                visibility: visible;
            }

            body.print-staff #stmsPrintLetterhead {
                display: block !important;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
            }

            body.print-staff #staffDetailCard {
                margin-top: 140px !important;
            }

            body.print-staff #directoryCard {
                display: none !important;
            }

            body.print-staff #staffDetailCard {
                display: block !important;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                margin: 0;
                border-width: 1px;
                box-shadow: none;
            }

            body.print-staff .no-print {
                display: none !important;
            }

            body.print-staff #joinedList {
                max-height: none !important;
                overflow: visible !important;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-unit-director-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Directories
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Browse offices, staff, and detailed training records.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <article id="directoryCard" class="rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="directory-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Office Directories
                    </h2>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        Select an office card to view office head and staff records.
                    </p>
                </div>

                <div class="no-print flex flex-wrap items-center gap-2">
                   <div class="relative w-[220px] max-w-full shrink-0">
                        <label for="directoryAcademicYear" class="sr-only">Academic year</label>

                        <select
                            id="directoryAcademicYear"
                            class="block h-9 w-full appearance-none rounded-lg border border-[#1A237E] bg-white
                                pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm
                                focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            @foreach ($academicYears as $year)
                                <option value="{{ $year }}" @selected($loop->first)>
                                    Academic Year {{ $year }}
                                </option>
                            @endforeach
                        </select>

                        <i
                            data-lucide="chevron-down"
                            class="pointer-events-none absolute right-2 top-1/2 h-3.5 w-3.5
                                -translate-y-1/2 text-[#1B2559]"
                        ></i>
                    </div>

                    <button
                        type="button"
                        id="directoryExportOpen"
                        aria-haspopup="dialog"
                        aria-controls="directoryExportModal"
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        Print / Export
                    </button>
                </div>
            </div>

            <!-- Office filters -->
            <div class="directory-office-grid mt-4" role="group" aria-label="Offices">
                @foreach ($offices as $office)
                    <button
                        type="button"
                        data-office-tab="{{ $office['code'] }}"
                        aria-controls="officePanel-{{ $office['code'] }}"
                        aria-pressed="false"
                        class="directory-office-card flex min-h-[88px] items-center gap-2 rounded-xl
                               px-3 py-2.5 text-left shadow-sm focus:outline-none sm:min-h-[104px] sm:gap-3
                               sm:px-4 sm:py-3.5 focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                        style="--office-color: {{ $office['color'] }}"
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-slate-50 p-1.5 sm:h-14 sm:w-14 sm:p-2">
                            <img
                                src="{{ asset($office['logo']) }}"
                                alt=""
                                class="h-full w-full object-contain"
                                loading="lazy"
                            >
                        </span>
                        <span class="flex min-w-0 flex-1 flex-col items-start">
                            <span class="text-[15px] font-extrabold uppercase leading-tight tracking-wide">
                                {{ $office['code'] }}
                            </span>
                            <span class="directory-office-subtitle mt-1 text-[15px] font-semibold leading-tight text-slate-500">
                                Office staff
                            </span>
                        </span>
                        <span class="directory-office-count flex h-9 min-w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 px-2 text-[15px] font-bold leading-none text-[#1B2559] sm:h-10 sm:min-w-10 sm:px-2.5">
                                {{ count($office['staff']) }}
                        </span>
                    </button>
                @endforeach
            </div>

            <section id="officePanelPrompt" class="mt-4" aria-label="Office records">
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                        Office Head: -
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[880px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="h-9 w-[24%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                    <th scope="col" class="h-9 w-[14%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                    <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                    <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                    <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organized</th>
                                    <th scope="col" class="h-9 w-[9%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                    <th scope="col" class="h-9 w-[27%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                        Select an office card above to view staff records.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                        Office Training Details
                    </div>
                    <div class="overflow-x-auto">
                        <div class="directory-scroll max-h-[320px] overflow-y-auto">
                            <table class="w-full min-w-[1000px] border-collapse text-left">
                                <thead>
                                    <tr>
                                        <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Staff</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Nature</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Scope</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[14%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                            Select an office card above to view training details.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Office records -->
            @foreach ($offices as $office)
                <section
                    id="officePanel-{{ $office['code'] }}"
                    data-office-panel="{{ $office['code'] }}"
                    role="region"
                    aria-label="{{ $office['code'] }} office records"
                    class="hidden mt-4"
                >
                    <!-- Staff records -->
                    <div class="overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                            Office Head: {{ $office['head'] }} ({{ $office['code'] }})
                            <span class="mx-1.5 text-slate-400" aria-hidden="true">•</span>
                            Staff: {{ count($office['staff']) }}
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[880px] border-collapse text-left">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 w-[24%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="h-9 w-[14%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                        <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organized</th>
                                        <th scope="col" class="h-9 w-[9%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                        <th scope="col" class="h-9 w-[27%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($office['staff'] as $staff)
                                        <tr class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]">
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                {{ $staff['name'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['total'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['facilitated'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['participated'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['organized'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['speaker'] }}</td>
                                            <td class="px-4 py-3.5">
                                                <div class="flex flex-nowrap items-center gap-1.5">
                                                    <button
                                                        type="button"
                                                        data-staff-info
                                                        data-office="{{ $office['code'] }}"
                                                        data-name="{{ $staff['name'] }}"
                                                        aria-controls="staffDetailCard"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#4318FF] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                    >
                                                        <i data-lucide="user-round" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                                                        View Staff Info
                                                    </button>

                                                    <button
                                                        type="button"
                                                        data-assign-training
                                                        data-office="{{ $office['code'] }}"
                                                        data-name="{{ $staff['name'] }}"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#10B981] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                                    >
                                                        <i data-lucide="calendar-plus" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                                                        Assign Training
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                                No staff records for this office.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Office training details -->
                    <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                            Office Training Details
                        </div>

                        <div class="overflow-x-auto">
                            <div class="directory-scroll max-h-[320px] overflow-y-auto">
                                <table class="w-full min-w-[1000px] border-collapse text-left">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Staff</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Nature</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Scope</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[14%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($office['trainings'] as $training)
                                            <tr class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]">
                                                <td class="whitespace-nowrap px-4 py-3 text-[11px] font-bold text-[#1B2559]">{{ $training['staff'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['title'] }}</td>
                                                <td class="whitespace-nowrap px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['dateLabel'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['role'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['category'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['nature'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['scope'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['venue'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                                    No training records for this office.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            @endforeach
        </article>

        <!-- Staff detail (opens from "View Staff Info") -->
        <section
            id="staffDetailCard"
            class="hidden mt-4 rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm focus:outline-none sm:p-6"
            aria-labelledby="staffDetailName"
            tabindex="-1"
        >
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span
                        id="staffDetailInitials"
                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#1A237E] text-[15px] font-bold text-white"
                        aria-hidden="true"
                    ></span>

                    <div class="min-w-0">
                        <h2 id="staffDetailName" class="truncate text-[22px] font-bold leading-tight text-[#1B2559]"></h2>
                        <p id="staffDetailMeta" class="mt-0.5 text-[12px] text-slate-500"></p>
                    </div>
                </div>

                <div class="no-print flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    <div class="relative w-full sm:w-auto">
                        <label for="staffDetailPeriod" class="sr-only">Period</label>
                        <select
                            id="staffDetailPeriod"
                            class="h-9 w-full appearance-none sm:w-[190px] rounded-lg border border-[#1A237E] bg-white
                                   pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                   focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="FULL">Full Year</option>
                            <option value="SEM1">1st Semester (Aug – Dec)</option>
                            <option value="SEM2">2nd Semester (Jan – May)</option>
                        </select>
                        <i
                            data-lucide="chevron-down"
                            class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            aria-hidden="true"
                        ></i>
                    </div>

                    <button
                        type="button"
                        id="staffDetailAssign"
                        class="inline-flex h-9 min-w-0 flex-1 items-center justify-center gap-1.5 sm:flex-none rounded-lg bg-[#10B981] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="calendar-plus" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span class="truncate">Assign Training</span>
                    </button>

                    <button
                        type="button"
                        id="staffDetailExport"
                        aria-haspopup="dialog"
                        aria-controls="staffExportModal"
                        class="inline-flex h-9 min-w-0 flex-1 items-center justify-center gap-1.5 sm:flex-none rounded-lg bg-[#64748B] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#475569] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#64748B]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        <span class="truncate">Print / Export<span class="hidden sm:inline"> Staff Info</span></span>
                    </button>

                    <button
                        type="button"
                        id="staffDetailClose"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 bg-white
                               text-[#1B2559] shadow-sm transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                        aria-label="Close staff information"
                        title="Close"
                    >
                        <i data-lucide="x" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <!-- Summary -->
            <dl class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ([
                    ['total', 'Total Trainings'],
                    ['Facilitator', 'Facilitated'],
                    ['Participant', 'Participated'],
                    ['Organizer', 'Organized'],
                    ['Speaker', 'Speaker'],
                    ['Documenter', 'Documented'],
                ] as [$statKey, $statLabel])
                    <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-3 py-2.5">
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">{{ $statLabel }}</dt>
                        <dd
                            data-stat="{{ $statKey }}"
                            class="mt-0.5 text-[22px] font-bold leading-none {{ $statKey === 'total' ? 'text-[#4318FF]' : 'text-[#1B2559]' }}"
                        >0</dd>
                    </div>
                @endforeach
            </dl>

            <!-- Selected training / event -->
            <div id="eventDetailPanel" class="mt-4 rounded-lg border border-[#C7D2FE] bg-[#F4F7FE] p-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-[13px] font-bold text-[#1B2559]">Selected Training / Event Details</h3>

                    <button
                        type="button"
                        id="eventDetailClear"
                        class="no-print hidden inline-flex h-7 items-center gap-1 rounded-md px-2 text-[10px] font-bold text-[#4318FF]
                               transition hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="x" class="h-3 w-3 shrink-0" aria-hidden="true"></i>
                        Clear selection
                    </button>
                </div>

                <p
                    id="eventDetailEmpty"
                    class="mt-3 rounded-lg border border-dashed border-slate-300 bg-white px-3 py-4 text-center text-[12px] text-slate-500"
                >
                    Choose <strong class="text-[#1B2559]">View Events</strong> from Participation Roles or Event Categories,
                    or open a joined training, then select an event to see its full details here.
                </p>

                <div id="eventDetailBody" class="mt-3 hidden">
                    <dl class="grid gap-2 sm:grid-cols-2">
                        @foreach ([
                            ['title', 'Title', true],
                            ['date', 'Date', false],
                            ['role', 'Participation Role', false],
                            ['office', 'Office', false],
                            ['category', 'Category', false],
                            ['scope', 'Scope', false],
                            ['nature', 'Nature', false],
                            ['venue', 'Venue', false],
                        ] as [$fieldKey, $fieldLabel, $fieldWide])
                            <div class="rounded-md border border-slate-200 bg-white px-3 py-2 {{ $fieldWide ? 'sm:col-span-2' : '' }}">
                                <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">{{ $fieldLabel }}</dt>
                                <dd data-field="{{ $fieldKey }}" class="mt-0.5 text-[12px] font-semibold text-[#1B2559]"></dd>
                            </div>
                        @endforeach
                    </dl>

                    <div class="mt-3 border-t border-slate-200 pt-3">
                        <h4 class="text-[11px] font-bold uppercase tracking-wide text-[#1B2559]">Certificates</h4>
                        <ul id="eventDetailCertificates" class="mt-1.5 space-y-1 text-[12px] text-[#1B2559]"></ul>
                    </div>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-3">
                <!-- Participation roles -->
                <article class="rounded-lg border border-slate-200 border-t-[4px] border-t-[#10B981] bg-white p-4">
                    <h3 class="text-[13px] font-bold text-[#1B2559]">Participation Roles</h3>

                    <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full min-w-[260px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Count</th>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody id="roleRows"></tbody>
                        </table>
                    </div>

                    <div id="roleEvents" class="mt-3 hidden rounded-lg border border-[#10B981]/50 bg-[#F0FDF9] p-3" aria-live="polite"></div>
                </article>

                <!-- Event categories -->
                <article class="rounded-lg border border-slate-200 border-t-[4px] border-t-[#8B5CF6] bg-white p-4">
                    <h3 class="text-[13px] font-bold text-[#1B2559]">Event Categories</h3>

                    <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full min-w-[260px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Count</th>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody id="categoryRows"></tbody>
                        </table>
                    </div>

                    <div id="categoryEvents" class="mt-3 hidden rounded-lg border border-[#8B5CF6]/40 bg-[#F8F5FF] p-3" aria-live="polite"></div>
                </article>

                <!-- Joined trainings -->
                <article class="rounded-lg border border-slate-200 bg-white p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-[13px] font-bold text-[#1B2559]">Joined Trainings</h3>
                        <span id="joinedCount" class="rounded-full bg-[#EEF2FF] px-2.5 py-0.5 text-[10px] font-bold text-[#1A237E]">0</span>
                    </div>

                    <div id="joinedList" class="directory-scroll mt-3 max-h-[26rem] space-y-2 overflow-y-auto pr-1"></div>
                </article>
            </div>
        </section>
    </main>

    <!-- Assign training modal -->
    <div
        id="assignTrainingModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[560px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="assignTrainingTitle"
                tabindex="-1"
            >
                <h2 id="assignTrainingTitle" class="pr-10 text-[20px] font-bold leading-tight text-[#1B2559]">
                    Assign Training
                </h2>
                <p id="assignTrainingStaff" class="mt-1 text-[12px] font-bold text-slate-500"></p>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close assign training"
                >
                    <i data-lucide="x" class="h-5 w-5 shrink-0" aria-hidden="true"></i>
                </button>

                <form id="assignTrainingForm" class="mt-5">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="assignTrainingName" class="text-[11px] font-bold text-[#1B2559]">Training / Event</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignTrainingName"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingPool as $training)
                                        <option value="{{ $training['title'] }}">{{ $training['title'] }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div>
                            <label for="assignTrainingDate" class="text-[11px] font-bold text-[#1B2559]">Date</label>
                            <input
                                type="date"
                                id="assignTrainingDate"
                                required
                                class="mt-1.5 h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                        </div>

                        <div>
                            <label for="assignTrainingRole" class="text-[11px] font-bold text-[#1B2559]">Role</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignTrainingRole"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingRoles as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="assignTrainingNotes" class="text-[11px] font-bold text-[#1B2559]">
                                Notes <span class="font-normal text-slate-400">(optional)</span>
                            </label>
                            <textarea
                                id="assignTrainingNotes"
                                rows="3"
                                class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                            ></textarea>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end gap-2">
                        <button
                            type="button"
                            data-modal-close
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md border border-slate-300 bg-white px-4
                                   text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-slate-400/40"
                        >
                            <i data-lucide="x" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-4
                                   text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="calendar-check" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                            Assign Training
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Print / Export modal (office directory) -->
    <div
        id="directoryExportModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[460px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="directoryExportTitle"
                tabindex="-1"
            >
                <h2 id="directoryExportTitle" class="pr-10 text-[20px] font-bold leading-tight text-[#1B2559]">
                    Print / Export
                </h2>
                <p class="mt-1 text-[12px] leading-snug text-slate-500">
                    Print the selected office directory or export its staff records as an Excel (.xlsx) file.
                </p>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close print and export"
                >
                    <i data-lucide="x" class="h-5 w-5 shrink-0" aria-hidden="true"></i>
                </button>

                <div class="mt-5 grid gap-2">
                    <button
                        type="button"
                        id="directoryExportPrint"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#4318FF] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        Print selected office
                    </button>

                    <button
                        type="button"
                        id="directoryExportCsv"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="download" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        Export staff records (Excel)
                    </button>

                    <button
                        type="button"
                        data-modal-close
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        <i data-lucide="x" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Print / Export modal (single staff record) -->
    <div
        id="staffExportModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[460px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="staffExportTitle"
                tabindex="-1"
            >
                <h2 id="staffExportTitle" class="pr-10 text-[20px] font-bold leading-tight text-[#1B2559]">
                    Print / Export Staff Info
                </h2>
                <p id="staffExportSummary" class="mt-1 text-[12px] leading-snug text-slate-500"></p>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close print and export"
                >
                    <i data-lucide="x" class="h-5 w-5 shrink-0" aria-hidden="true"></i>
                </button>

                <div class="mt-5 grid gap-2">
                    <button
                        type="button"
                        id="staffExportPrint"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#4318FF] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        Print staff record
                    </button>

                    <button
                        type="button"
                        id="staffExportCsv"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="download" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                        Export trainings (Excel)
                    </button>

                    <button
                        type="button"
                        data-modal-close
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        <i data-lucide="x" class="h-3.5 w-3.5 shrink-0" aria-hidden="true"></i>
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Demo feedback toast -->
    <div
        id="directoryToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[320px] rounded-lg border border-[#10B981]
               bg-white px-4 py-3 text-[12px] font-bold text-[#1B2559] shadow-xl"
    ></div>
@endsection

@push('scripts')
    <script>
        (() => {
            const offices = @json($offices);
            const tabs = [...document.querySelectorAll('[data-office-tab]')];
            const panels = [...document.querySelectorAll('[data-office-panel]')];
            const promptPanel = document.getElementById('officePanelPrompt');
            const toast = document.getElementById('directoryToast');
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const scrollBehavior = prefersReducedMotion ? 'auto' : 'smooth';

            let activeOffice = null;
            let toastTimer = null;
            let hideStaffDetail = () => {};

            const showToast = (message) => {
                if (!toast) return;

                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
            };

            const selectOffice = (code, { focus = false } = {}) => {
                const tab = tabs.find((item) => item.dataset.officeTab === code);
                if (!tab) return;

                activeOffice = activeOffice === code ? null : code;

                tabs.forEach((item) => {
                    const active = activeOffice !== null && item.dataset.officeTab === activeOffice;

                    item.setAttribute('aria-pressed', String(active));
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', activeOffice === null || panel.dataset.officePanel !== activeOffice);
                });
                promptPanel.classList.toggle('hidden', activeOffice !== null);

                // A staff record belongs to one office, so close it when the office changes.
                hideStaffDetail(activeOffice);

                if (focus) {
                    tab.focus({ preventScroll: true });
                }
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => selectOffice(tab.dataset.officeTab));

                // Arrow-key navigation across the office cards.
                tab.addEventListener('keydown', (event) => {
                    const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
                    if (!keys.includes(event.key)) return;

                    event.preventDefault();

                    let nextIndex = index;

                    if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                    if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                    if (event.key === 'Home') nextIndex = 0;
                    if (event.key === 'End') nextIndex = tabs.length - 1;

                    selectOffice(tabs[nextIndex].dataset.officeTab, { focus: true });
                });
            });

            // ----- Shared modal behavior -----
            const setupModal = (modal) => {
                if (!modal) return null;

                const panel = modal.querySelector('[role="dialog"]');
                let activeTrigger = null;

                const close = () => {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('scroll-locked');

                    if (activeTrigger && document.contains(activeTrigger)) {
                        activeTrigger.focus({ preventScroll: true });
                    }

                    activeTrigger = null;
                };

                const open = (trigger) => {
                    activeTrigger = trigger || document.activeElement;

                    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                    document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                    document.body.classList.add('scroll-locked');

                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                    panel?.focus({ preventScroll: true });
                };

                modal.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', close);
                });

                modal.addEventListener('click', (event) => {
                    if (panel && !panel.contains(event.target)) {
                        close();
                    }
                });

                modal.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab') return;

                    const focusable = [...modal.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                    )].filter((element) => element.getClientRects().length > 0);

                    if (focusable.length === 0) return;

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (event.shiftKey && (document.activeElement === first || document.activeElement === panel)) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                });

                window.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        close();
                    }
                });

                return { open, close };
            };

            const assignModal = setupModal(document.getElementById('assignTrainingModal'));
            const exportModal = setupModal(document.getElementById('directoryExportModal'));
            const staffExportModal = setupModal(document.getElementById('staffExportModal'));

            const findStaff = (officeCode, name) => {
                const office = offices.find((item) => item.code === officeCode);
                const member = office?.staff.find((item) => item.name === name);

                return office && member ? { office, member } : null;
            };

            const escapeCsv = (value) => `"${String(value).replaceAll('"', '""')}"`;

            const downloadCsv = (rows, filename) => {
                const csv = rows.map((row) => row.map(escapeCsv).join(',')).join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = filename;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            };

            const el = (tag, className = '', text = '') => {
                const node = document.createElement(tag);

                if (className) node.className = className;
                if (text) node.textContent = text;

                return node;
            };

            // ----- Staff detail -----
            const ROLE_ORDER = ['Facilitator', 'Participant', 'Organizer', 'Speaker', 'Documenter'];

            const detailCard = document.getElementById('staffDetailCard');
            const sd = {
                initials: document.getElementById('staffDetailInitials'),
                name: document.getElementById('staffDetailName'),
                meta: document.getElementById('staffDetailMeta'),
                period: document.getElementById('staffDetailPeriod'),
                assign: document.getElementById('staffDetailAssign'),
                export: document.getElementById('staffDetailExport'),
                close: document.getElementById('staffDetailClose'),
                panel: document.getElementById('eventDetailPanel'),
                empty: document.getElementById('eventDetailEmpty'),
                body: document.getElementById('eventDetailBody'),
                clear: document.getElementById('eventDetailClear'),
                certificates: document.getElementById('eventDetailCertificates'),
                roleRows: document.getElementById('roleRows'),
                categoryRows: document.getElementById('categoryRows'),
                roleEvents: document.getElementById('roleEvents'),
                categoryEvents: document.getElementById('categoryEvents'),
                joinedList: document.getElementById('joinedList'),
                joinedCount: document.getElementById('joinedCount'),
            };

            let detail = null; // { officeCode, name, trigger }
            const view = { period: 'FULL', selectedId: null, activeRole: null, activeCategory: null };
            const openIds = new Set();

            const initialsOf = (fullName) => {
                const parts = fullName.split(/\s+/).filter(Boolean);

                return ((parts[0]?.[0] || '') + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
            };

            const inPeriod = (event, period) => {
                const month = Number(event.date.slice(5, 7));

                if (period === 'SEM1') return month >= 8 && month <= 12;
                if (period === 'SEM2') return month >= 1 && month <= 5;

                return true;
            };

            const periodLabel = () => ({
                FULL: 'Full Year',
                SEM1: '1st Semester',
                SEM2: '2nd Semester',
            }[view.period]);

            const visibleEvents = (member) => member.events
                .map((event, id) => ({ ...event, id }))
                .filter((event) => inPeriod(event, view.period));

            const viewEventsButton = (count, expanded, onClick) => {
                const button = el('button');
                button.type = 'button';

                if (count === 0) {
                    button.disabled = true;
                    button.textContent = 'No events';
                    button.className = 'inline-flex h-7 cursor-not-allowed items-center whitespace-nowrap rounded-md bg-slate-100 px-2.5 text-[10px] font-bold text-slate-400';

                    return button;
                }

                button.textContent = expanded ? 'Hide Events' : 'View Events';
                button.setAttribute('aria-expanded', String(expanded));
                button.className = 'inline-flex h-7 items-center whitespace-nowrap rounded-md px-2.5 text-[10px] font-bold text-white shadow-sm transition ' +
                    'focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40 ' +
                    (expanded ? 'bg-[#1A237E] hover:bg-[#151c63]' : 'bg-[#4318FF] hover:bg-[#3510D6]');
                button.addEventListener('click', onClick);

                return button;
            };

            const eventButton = (event) => {
                const item = el('li');
                const button = el('button');
                const selected = view.selectedId === event.id;

                button.type = 'button';
                button.setAttribute('aria-pressed', String(selected));
                button.className = 'flex w-full items-start justify-between gap-2 rounded-md px-2 py-1.5 text-left text-[11px] transition ' +
                    'focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40 ' +
                    (selected ? 'bg-white ring-1 ring-[#4318FF]' : 'hover:bg-white');
                button.append(
                    el('span', 'font-bold text-[#4318FF]', event.title),
                    el('span', 'shrink-0 text-slate-500', event.dateLabel)
                );
                button.addEventListener('click', () => selectEvent(event.id, { scroll: true }));

                item.append(button);

                return item;
            };

            const renderEventList = (container, heading, events) => {
                container.replaceChildren();

                if (!events) {
                    container.classList.add('hidden');
                    return;
                }

                const list = el('ul', 'mt-2 space-y-0.5');
                events.forEach((event) => list.append(eventButton(event)));

                container.append(el('p', 'text-[11px] font-bold text-[#1B2559]', heading), list);
                container.classList.remove('hidden');
            };

            const renderEventDetail = (event, office) => {
                const hasEvent = Boolean(event);

                sd.empty.classList.toggle('hidden', hasEvent);
                sd.body.classList.toggle('hidden', !hasEvent);
                sd.clear.classList.toggle('hidden', !hasEvent);

                if (!hasEvent) return;

                const fields = {
                    title: event.title,
                    date: event.dateLabel,
                    role: event.role,
                    office: office.code,
                    category: event.category,
                    scope: event.scope,
                    nature: event.nature,
                    venue: event.venue,
                };

                detailCard.querySelectorAll('[data-field]').forEach((node) => {
                    node.textContent = fields[node.dataset.field] ?? '';
                });

                sd.certificates.replaceChildren();

                if (event.certificates.length === 0) {
                    sd.certificates.append(el('li', 'text-slate-500', 'No certificates uploaded.'));
                } else {
                    event.certificates.forEach((file) => {
                        sd.certificates.append(el('li', 'break-all', `• ${file}`));
                    });
                }
            };

            const renderJoined = (events) => {
                sd.joinedList.replaceChildren();
                sd.joinedCount.textContent = String(events.length);

                if (events.length === 0) {
                    sd.joinedList.append(el(
                        'p',
                        'rounded-lg border border-dashed border-slate-300 px-3 py-4 text-center text-[11px] text-slate-500',
                        'No trainings in this period.'
                    ));
                    return;
                }

                events.forEach((event, index) => {
                    const selected = view.selectedId === event.id;
                    const details = el(
                        'details',
                        'rounded-lg border bg-white ' + (selected ? 'border-[#4318FF] ring-1 ring-[#4318FF]/30' : 'border-slate-200')
                    );
                    details.open = openIds.has(event.id);

                    const summary = el('summary', 'flex cursor-pointer list-none items-start gap-2 px-3 py-2.5 text-[12px] font-bold text-[#1B2559]');
                    summary.append(
                        el('span', 'joined-caret mt-0.5 text-[10px] text-slate-500', '▸'),
                        el('span', '', `${index + 1}. ${event.title} - ${event.role}`)
                    );

                    const body = el('div', 'border-t border-slate-100 px-3 pb-3 pt-2');
                    const facts = el('dl', 'grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px]');

                    [
                        ['Date', event.dateLabel],
                        ['Participation Role', event.role],
                        ['Category', event.category],
                        ['Nature', event.nature],
                        ['Scope', event.scope],
                        ['Venue', event.venue],
                    ].forEach(([label, value]) => {
                        const group = el('div', label === 'Venue' || label === 'Category' ? 'col-span-2' : '');
                        group.append(
                            el('dt', 'text-[9px] font-bold uppercase tracking-wide text-slate-500', label),
                            el('dd', 'font-semibold text-[#1B2559]', value)
                        );
                        facts.append(group);
                    });

                    const certificates = el('div', 'mt-2.5 border-t border-slate-100 pt-2');
                    const certificateList = el('ul', 'mt-1 space-y-0.5 text-[11px] text-[#1B2559]');

                    certificates.append(el('p', 'text-[9px] font-bold uppercase tracking-wide text-slate-500', 'Certificates'));
                    (event.certificates.length ? event.certificates : ['No certificates uploaded.']).forEach((file) => {
                        certificateList.append(el('li', 'break-all', event.certificates.length ? `• ${file}` : file));
                    });
                    certificates.append(certificateList);

                    body.append(facts, certificates);
                    details.append(summary, body);
                    details.addEventListener('toggle', () => {
                        if (details.open) openIds.add(event.id);
                        else openIds.delete(event.id);
                    });

                    sd.joinedList.append(details);
                });
            };

            const render = () => {
                const match = detail ? findStaff(detail.officeCode, detail.name) : null;
                if (!match) return;

                const { office, member } = match;
                const events = visibleEvents(member);

                sd.initials.textContent = initialsOf(member.name);
                sd.name.textContent = member.name;
                sd.meta.textContent = `${office.code} Office • ${member.role} • ${periodLabel()}`;

                // Counts
                const roleCounts = Object.fromEntries(ROLE_ORDER.map((role) => [role, 0]));
                const categoryCounts = new Map();

                events.forEach((event) => {
                    roleCounts[event.role] = (roleCounts[event.role] || 0) + 1;
                    categoryCounts.set(event.category, (categoryCounts.get(event.category) || 0) + 1);
                });

                detailCard.querySelectorAll('[data-stat]').forEach((node) => {
                    const key = node.dataset.stat;
                    node.textContent = String(key === 'total' ? events.length : (roleCounts[key] || 0));
                });

                // A selection can disappear when the period changes.
                if (view.activeRole && !roleCounts[view.activeRole]) view.activeRole = null;
                if (view.activeCategory && !categoryCounts.has(view.activeCategory)) view.activeCategory = null;
                if (view.selectedId !== null && !events.some((event) => event.id === view.selectedId)) view.selectedId = null;

                // Participation roles
                sd.roleRows.replaceChildren();
                ROLE_ORDER.forEach((role) => {
                    const count = roleCounts[role] || 0;
                    const active = view.activeRole === role;
                    const row = el('tr', 'border-t border-slate-200 ' + (active ? 'bg-[#F0FDF9]' : ''));
                    const action = el('td', 'px-3 py-2');

                    action.append(viewEventsButton(count, active, () => {
                        view.activeRole = active ? null : role;
                        render();
                    }));
                    row.append(
                        el('td', 'px-3 py-2 text-[12px] text-[#1B2559]', role),
                        el('td', 'px-3 py-2 text-[12px] font-bold text-[#1B2559]', String(count)),
                        action
                    );
                    sd.roleRows.append(row);
                });

                renderEventList(
                    sd.roleEvents,
                    `${view.activeRole} events`,
                    view.activeRole ? events.filter((event) => event.role === view.activeRole) : null
                );

                // Event categories
                sd.categoryRows.replaceChildren();

                if (categoryCounts.size === 0) {
                    const row = el('tr');
                    const cell = el('td', 'px-3 py-4 text-center text-[11px] text-slate-500', 'No events in this period.');
                    cell.colSpan = 3;
                    row.append(cell);
                    sd.categoryRows.append(row);
                }

                [...categoryCounts.entries()]
                    .sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0]))
                    .forEach(([category, count]) => {
                        const active = view.activeCategory === category;
                        const row = el('tr', 'border-t border-slate-200 ' + (active ? 'bg-[#F8F5FF]' : ''));
                        const action = el('td', 'px-3 py-2');

                        action.append(viewEventsButton(count, active, () => {
                            view.activeCategory = active ? null : category;
                            render();
                        }));
                        row.append(
                            el('td', 'px-3 py-2 text-[12px] text-[#1B2559]', category),
                            el('td', 'px-3 py-2 text-[12px] font-bold text-[#1B2559]', String(count)),
                            action
                        );
                        sd.categoryRows.append(row);
                    });

                renderEventList(
                    sd.categoryEvents,
                    `${view.activeCategory} events`,
                    view.activeCategory ? events.filter((event) => event.category === view.activeCategory) : null
                );

                renderJoined(events);
                renderEventDetail(events.find((event) => event.id === view.selectedId), office);
            };

            const selectEvent = (id, { scroll = false } = {}) => {
                view.selectedId = id;
                openIds.add(id);
                render();

                if (scroll) {
                    sd.panel.scrollIntoView({ behavior: scrollBehavior, block: 'nearest' });
                }
            };

            const openStaffDetail = (officeCode, name, trigger) => {
                const match = findStaff(officeCode, name);
                if (!match) return;

                detail = { officeCode: match.office.code, name: match.member.name, trigger };
                view.period = 'FULL';
                view.selectedId = null;
                view.activeRole = null;
                view.activeCategory = null;
                openIds.clear();
                sd.period.value = 'FULL';

                render();
                detailCard.classList.remove('hidden');
                detailCard.scrollIntoView({ behavior: scrollBehavior, block: 'start' });
                detailCard.focus({ preventScroll: true });
            };

            hideStaffDetail = (nextOffice = null) => {
                if (!detail) return;
                if (nextOffice !== null && nextOffice === detail.officeCode) return;

                detailCard.classList.add('hidden');
                detail = null;
            };

            document.querySelectorAll('[data-staff-info]').forEach((button) => {
                button.addEventListener('click', () => {
                    openStaffDetail(button.dataset.office, button.dataset.name, button);
                });
            });

            sd.period.addEventListener('change', () => {
                view.period = sd.period.value;
                render();
            });

            sd.clear.addEventListener('click', () => {
                view.selectedId = null;
                render();
            });

            sd.close.addEventListener('click', () => {
                const trigger = detail?.trigger;

                hideStaffDetail();
                document.getElementById('directoryCard')?.scrollIntoView({ behavior: scrollBehavior, block: 'start' });

                if (trigger && document.contains(trigger)) {
                    trigger.focus({ preventScroll: true });
                }
            });

            // ----- Assign training -----
            const assignmentBoardUrl = @json(route('unit-director.training-assignments'));

            const goToAssignmentBoard = (officeCode, name) => {
                if (!officeCode) return;

                const params = new URLSearchParams({ office: officeCode });

                if (name) {
                    params.set('staff', name);
                }

                window.location.href = `${assignmentBoardUrl}?${params.toString()}`;
            };

            document.querySelectorAll('[data-assign-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    goToAssignmentBoard(button.dataset.office, button.dataset.name);
                });
            });

            sd.assign.addEventListener('click', () => {
                if (detail) goToAssignmentBoard(detail.officeCode, detail.name);
            });

            // ----- Print / Export (office directory) -----
            const exportOpen = document.getElementById('directoryExportOpen');

            exportOpen?.addEventListener('click', () => {
                exportModal?.open(exportOpen);
            });

            document.getElementById('directoryExportPrint')?.addEventListener('click', async () => {
                exportModal?.close();
                const office = offices.find((item) => item.code === activeOffice);
                await window.StmsExport.printContent(
                    `${office?.code ?? 'Office'} Staff Directory Report`,
                    document.getElementById('directoryCard'),
                    window.StmsExport.generatedMeta(office ? `Office: ${office.code}` : '')
                );
            });

            document.getElementById('directoryExportCsv')?.addEventListener('click', async () => {
                const office = offices.find((item) => item.code === activeOffice);
                if (!office) return;

                const rows = office.staff.map((member) => [
                    member.name,
                    member.role,
                    member.total,
                    member.facilitated,
                    member.participated,
                    member.organized,
                    member.speaker,
                ]);

                await window.StmsExport.downloadExcel(
                    `directory-${office.code.toLowerCase()}-staff`,
                    `${office.code} Staff Directory Report`,
                    ['Name', 'Role', 'Total Trainings', 'Facilitated', 'Participated', 'Organized', 'Speaker'],
                    rows,
                    window.StmsExport.generatedMeta(`Office: ${office.code}`)
                );

                exportModal?.close();
                showToast(`${office.code} staff records exported.`);
            });

            // ----- Print / Export (single staff record) -----
            const staffExportSummary = document.getElementById('staffExportSummary');

            sd.export.addEventListener('click', () => {
                const match = detail ? findStaff(detail.officeCode, detail.name) : null;
                if (!match) return;

                const count = visibleEvents(match.member).length;
                staffExportSummary.textContent =
                    `${match.member.name} • ${periodLabel()} • ${count} training${count === 1 ? '' : 's'}.`;

                staffExportModal?.open(sd.export);
            });

            document.getElementById('staffExportPrint')?.addEventListener('click', async () => {
                staffExportModal?.close();

                const match = detail ? findStaff(detail.officeCode, detail.name) : null;
                if (!match) return;

                const previous = [...sd.joinedList.querySelectorAll('details')].map((node) => [node, node.open]);
                previous.forEach(([node]) => { node.open = true; });

                try {
                    await window.StmsExport.printContent(
                        `${match.member.name} — Staff Training Report`,
                        document.getElementById('staffDetailCard'),
                        window.StmsExport.generatedMeta(`${match.office.code} · ${periodLabel()}`)
                    );
                } finally {
                    previous.forEach(([node, wasOpen]) => { node.open = wasOpen; });
                }
            });

            document.getElementById('staffExportCsv')?.addEventListener('click', async () => {
                const match = detail ? findStaff(detail.officeCode, detail.name) : null;
                if (!match) return;

                const { office, member } = match;
                const slug = member.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                const rows = visibleEvents(member).map((event) => [
                    event.title,
                    event.dateLabel,
                    event.role,
                    event.category,
                    event.nature,
                    event.scope,
                    event.venue,
                ]);

                await window.StmsExport.downloadExcel(
                    `${office.code.toLowerCase()}-${slug}-${view.period.toLowerCase()}-trainings`,
                    `${member.name} — Training History Report`,
                    ['Training / Event', 'Date', 'Role', 'Category', 'Nature', 'Scope', 'Venue'],
                    rows,
                    window.StmsExport.generatedMeta(`${office.code} · ${periodLabel()}`)
                );

                staffExportModal?.close();
                showToast(`${member.name}'s trainings exported.`);
            });
        })();
    </script>
@endpush