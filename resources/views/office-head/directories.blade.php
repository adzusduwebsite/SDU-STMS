@extends('layouts.office-head')

@php
    if (false) {
    $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
    $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    $staffDirectory = [
        [
            'name' => $displayName,
            'role' => 'Office Head',
            'total' => 6,
            'facilitated' => 0,
            'participated' => 0,
            'organized' => 3,
            'speaker' => 0,
        ],
        [
            'name' => 'Elena Mae R. Castro',
            'role' => 'Staff',
            'total' => 3,
            'facilitated' => 0,
            'participated' => 0,
            'organized' => 2,
            'speaker' => 0,
        ],
        [
            'name' => 'Gabriel H. Luna',
            'role' => 'Staff',
            'total' => 5,
            'facilitated' => 2,
            'participated' => 0,
            'organized' => 0,
            'speaker' => 0,
        ],
    ];

    $trainingDetails = [
        'Livelihood Program Design Workshop' => [
            'role' => 'Documenter',
            'category' => 'Peace Education & Advocacy',
            'nature' => 'External',
            'date' => 'Jun 3, 2026',
            'venue' => 'Community Learning Center',
            'scope' => '',
            'office' => $officeCode,
            'certificates' => [
                'Livelihood_Program_Design_Workshop_Proof_1_CompletionProof.pdf',
                'Livelihood_Program_Design_Workshop_Proof_2_Certificate.pdf',
                'Livelihood_Program_Design_Workshop_Proof_3_AttendanceSheet.jpg',
            ],
        ],
        'Leadership for Multi-Center Teams' => [
            'role' => 'Organizer',
            'category' => 'Cultural Heritage & Arts',
            'nature' => 'Internal',
            'date' => 'Jul 10, 2024',
            'venue' => 'Community Learning Center',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Leadership_for_Multi-Center_Teams_Proof_1_Certificate.pdf',
            ],
        ],
        'Digital Records and Analytics Training' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Mar 21, 2026',
            'venue' => 'Computer Laboratory 2',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Digital_Records_and_Analytics_Training_Proof_1_Certificate.pdf',
            ],
        ],
        'Volunteer Coordination Fundamentals' => [
            'role' => 'Organizer',
            'category' => 'Environmental Stewardship',
            'nature' => 'External',
            'date' => 'Sep 24, 2026',
            'venue' => 'Community Learning Center',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Volunteer_Coordination_Fundamentals_Proof_1_Certificate.pdf',
            ],
        ],
        'Stakeholder Engagement Simulation' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 23, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Stakeholder_Engagement_Simulation_Proof_1_Certificate.pdf',
            ],
        ],
        'Program Evaluation in Practice' => [
            'role' => 'Organizer',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Nov 11, 2025',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Program_Evaluation_in_Practice_Proof_1_Certificate.pdf',
            ],
        ],
        'Office Records Management Basics' => [
            'role' => 'Organizer',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Feb 26, 2026',
            'venue' => 'SDU Training Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Office_Records_Management_Basics_Proof_1_Certificate.pdf',
            ],
        ],
        'Green Office Practices Seminar' => [
            'role' => 'Organizer',
            'category' => 'Environmental Stewardship',
            'nature' => 'External',
            'date' => 'Mar 13, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Green_Office_Practices_Seminar_Proof_1_Certificate.pdf',
            ],
        ],
        'Effective Communication Workshop' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 17, 2026',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Effective_Communication_Workshop_Proof_1_Certificate.pdf',
            ],
        ],
        'Data Privacy Orientation' => [
            'role' => 'Facilitator',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Feb 05, 2026',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Data_Privacy_Orientation_Proof_1_Certificate.pdf',
            ],
        ],
        'Cybersecurity Awareness Session' => [
            'role' => 'Facilitator',
            'category' => 'Environmental Stewardship',
            'nature' => 'Internal',
            'date' => 'Mar 11, 2026',
            'venue' => 'Computer Laboratory 1',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Cybersecurity_Awareness_Session_Proof_1_Certificate.pdf',
            ],
        ],
        'Student Services Forum' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Mar 27, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Student_Services_Forum_Proof_1_Certificate.pdf',
            ],
        ],
        'Records Digitization Workshop' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 15, 2026',
            'venue' => 'Computer Laboratory 2',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Records_Digitization_Workshop_Proof_1_Certificate.pdf',
            ],
        ],
        'Annual Planning Retreat' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'May 08, 2026',
            'venue' => 'SDU Training Room',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Annual_Planning_Retreat_Proof_1_Certificate.pdf',
            ],
        ],
    ];

    $staffDetails = [
        $displayName => [
            'defaultEvent' => 'Leadership for Multi-Center Teams',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 0, 'events' => []],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 3, 'events' => [
                    'Leadership for Multi-Center Teams',
                    'Volunteer Coordination Fundamentals',
                    'Program Evaluation in Practice',
                ]],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 1, 'events' => ['Leadership for Multi-Center Teams']],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Volunteer Coordination Fundamentals']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Program Evaluation in Practice']],
                ['category' => 'Other', 'count' => 1, 'events' => ['Digital Records and Analytics Training']],
            ],
            'trainings' => [
                ['title' => 'Livelihood Program Design Workshop', 'role' => 'Documenter'],
                ['title' => 'Leadership for Multi-Center Teams', 'role' => 'Organizer'],
                ['title' => 'Digital Records and Analytics Training', 'role' => 'Documenter'],
                ['title' => 'Volunteer Coordination Fundamentals', 'role' => 'Organizer'],
                ['title' => 'Stakeholder Engagement Simulation', 'role' => 'Documenter'],
                ['title' => 'Program Evaluation in Practice', 'role' => 'Organizer'],
            ],
        ],
        'Elena Mae R. Castro' => [
            'defaultEvent' => 'Office Records Management Basics',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 0, 'events' => []],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 2, 'events' => [
                    'Office Records Management Basics',
                    'Green Office Practices Seminar',
                ]],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 0, 'events' => []],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Green Office Practices Seminar']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Office Records Management Basics']],
                ['category' => 'Other', 'count' => 1, 'events' => ['Effective Communication Workshop']],
            ],
            'trainings' => [
                ['title' => 'Office Records Management Basics', 'role' => 'Organizer'],
                ['title' => 'Green Office Practices Seminar', 'role' => 'Organizer'],
                ['title' => 'Effective Communication Workshop', 'role' => 'Documenter'],
            ],
        ],
        'Gabriel H. Luna' => [
            'defaultEvent' => 'Data Privacy Orientation',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 2, 'events' => [
                    'Data Privacy Orientation',
                    'Cybersecurity Awareness Session',
                ]],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 0, 'events' => []],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 0, 'events' => []],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Cybersecurity Awareness Session']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Data Privacy Orientation']],
                ['category' => 'Other', 'count' => 3, 'events' => [
                    'Student Services Forum',
                    'Records Digitization Workshop',
                    'Annual Planning Retreat',
                ]],
            ],
            'trainings' => [
                ['title' => 'Data Privacy Orientation', 'role' => 'Facilitator'],
                ['title' => 'Cybersecurity Awareness Session', 'role' => 'Facilitator'],
                ['title' => 'Student Services Forum', 'role' => 'Documenter'],
                ['title' => 'Records Digitization Workshop', 'role' => 'Documenter'],
                ['title' => 'Annual Planning Retreat', 'role' => 'Documenter'],
            ],
        ],
    ];

    // Role badge colors (shared by PHP markup and the JS-rendered details panel).
    $roleChipClasses = [
        'Facilitator' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Participant' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Organizer' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'Speaker' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Documenter' => 'bg-slate-100 text-slate-700 ring-slate-200',
    ];
    $defaultChip = 'bg-slate-100 text-slate-700 ring-slate-200';

    // Flatten each staff member's training history for the JS-rendered detail card.
    $directoryData = [];
    foreach ($staffDirectory as $staffIndex => $staff) {
        $detail = $staffDetails[$staff['name']] ?? ['trainings' => []];

        $events = collect($detail['trainings'] ?? [])
            ->map(function ($training) use ($trainingDetails) {
                $info = $trainingDetails[$training['title']] ?? [];
                $date = $info['date'] ?? '';

                return [
                    'title' => $training['title'],
                    'role' => $training['role'],
                    'date' => $date,
                    'dateLabel' => $date !== '' ? $date : '—',
                    'month' => $date !== '' ? (int) date('n', strtotime($date)) : 0,
                    'venue' => ($info['venue'] ?? '') !== '' ? $info['venue'] : '—',
                    'category' => ($info['category'] ?? '') !== '' ? $info['category'] : '—',
                    'nature' => ($info['nature'] ?? '') !== '' ? $info['nature'] : '—',
                    'scope' => ($info['scope'] ?? '') !== '' ? $info['scope'] : '—',
                    'certificates' => $info['certificates'] ?? [],
                ];
            })
            ->sortByDesc(fn ($event) => strtotime($event['date']) ?: 0)
            ->values()
            ->all();

        $directoryData[$staffIndex] = [
            'name' => $staff['name'],
            'role' => $staff['role'],
            'office' => $officeCode,
            'events' => $events,
        ];
    }
    }
@endphp

@section('title', 'Directories | SDU-STMS')

@push('styles')
    @vite('resources/css/office-head/directories.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Directories
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        {{ $officeCode }} staff records and training history for your unit (same layout as Director directories, scoped to your office).
                    </p>
                </div>
            </div>

        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <div id="directoryView">
            <section aria-labelledby="directory-heading">
                <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 id="directory-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                                {{ $officeCode }} Staff Directory
                            </h2>
                            <p class="mt-1 text-[12px] leading-snug text-[#1B2559]">
                                Staff list follows the global period filter. Use View Staff Info for details.
                            </p>
                        </div>

                        <div class="no-print flex flex-wrap items-center gap-2">
                            <div class="relative">
                                <label for="directoryAcademicYear" class="sr-only">Academic year</label>

                                <select
                                    id="directoryAcademicYear"
                                    class="h-9 w-[210px] appearance-none rounded-lg border border-[#1A237E] bg-white
                                           pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="full-year" selected>Full Year</option>
                                    <option value="first">1st Semester (Aug - Dec)</option>
                                    <option value="second">2nd Semester (Jan - May)</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>

                            <button
                                type="button"
                                id="directoryPrintExportButton"
                                aria-haspopup="dialog"
                                aria-controls="directoryPrintExportModal"
                                aria-expanded="false"
                                class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                       font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                            >
                                <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                                Print / Export
                            </button>
                        </div>
                    </div>

                    <div
                        id="directoryPrintExportModal"
                        class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="directoryPrintExportTitle"
                        aria-describedby="directoryPrintExportDescription"
                        aria-hidden="true"
                    >
                        <div
                            data-directory-export-panel
                            tabindex="-1"
                            class="w-full max-w-sm rounded-2xl border-[3px] border-[#1A237E] bg-white p-5 shadow-2xl"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <h2 id="directoryPrintExportTitle" class="text-[16px] font-bold text-[#1B2559]">
                                        Print / Export Directory
                                    </h2>
                                    <p id="directoryPrintExportDescription" class="mt-2 text-[12px] leading-snug text-slate-600">
                                        Print or export your {{ $officeCode }} directory for
                                        <strong id="directoryExportPeriod" class="font-semibold text-[#1B2559]">Full Year</strong>.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    data-directory-export-close
                                    aria-label="Close print and export dialog"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500
                                           transition-colors hover:bg-slate-100 hover:text-slate-700 focus:outline-none
                                           focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                >
                                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="mt-3 inline-flex items-center gap-2 rounded-md border border-blue-100 bg-blue-50 px-2.5 py-1.5">
                                <i data-lucide="building-2" class="h-3.5 w-3.5 text-[#4318FF]" aria-hidden="true"></i>
                                <span class="text-[11px] font-bold text-[#1B2559]">{{ $officeCode }}</span>
                                <span class="text-[10px] text-slate-500">Current office</span>
                            </div>

                            <div class="mt-5 flex flex-wrap justify-end gap-2">
                                <button
                                    type="button"
                                    data-directory-export-close
                                    class="inline-flex h-8 items-center justify-center rounded-md border border-slate-300
                                           bg-white px-3 text-[11px] font-semibold text-slate-700 transition
                                           hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="button"
                                    id="directoryPrintButton"
                                    class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md bg-[#4318FF] px-3
                                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                >
                                    <i data-lucide="printer" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Print
                                </button>
                                <button
                                    type="button"
                                    id="directoryExportButton"
                                    class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-3
                                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                >
                                    <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Export Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold text-[#1B2559]">
                            Office Head: {{ $displayName }} ({{ $officeCode }})<span class="mx-1.5 text-slate-400" aria-hidden="true">•</span>Staff: {{ count($staffDirectory) }}
                        </div>

                        <div class="overflow-x-auto">
                            <table class="print-table w-full min-w-[820px] border-collapse text-left">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 w-[25%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="h-9 w-[15%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Faci</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Parti</th>
                                        <th scope="col" class="h-9 w-[11%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organize</th>
                                        <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                        <th scope="col" class="h-9 w-[13%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($staffDirectory as $staffIndex => $staff)
                                        <tr
                                            data-directory-row
                                            data-name="{{ $staff['name'] }}"
                                            data-role="{{ $staff['role'] }}"
                                            data-total="{{ $staff['total'] }}"
                                            data-facilitated="{{ $staff['facilitated'] }}"
                                            data-participated="{{ $staff['participated'] }}"
                                            data-organized="{{ $staff['organized'] }}"
                                            data-speaker="{{ $staff['speaker'] }}"
                                            class="border-t border-slate-200"
                                        >
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                {{ $staff['name'] }}
                                            </td>
                                            <td data-cell="total" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['total'] }}
                                            </td>
                                            <td data-cell="facilitated" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['facilitated'] }}
                                            </td>
                                            <td data-cell="participated" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['participated'] }}
                                            </td>
                                            <td data-cell="organized" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['organized'] }}
                                            </td>
                                            <td data-cell="speaker" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['speaker'] }}
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <button
                                                    type="button"
                                                    data-staff-info-open
                                                    data-staff-index="{{ $staffIndex }}"
                                                    aria-controls="staffDetailView"
                                                    class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-[#4318FF] px-2.5
                                                           text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                >
                                                    <i data-lucide="eye" class="h-3 w-3" aria-hidden="true"></i>
                                                    View Staff Info
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>
            </section>
        </div>

        {{-- ============================ STAFF DETAIL VIEW ============================ --}}
        <div id="staffDetailView" class="hidden">
            <section
                id="staffDetailCard"
                class="mt-4 rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm focus:outline-none sm:p-6"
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
                                class="h-9 w-full appearance-none rounded-lg border border-[#1A237E] bg-white pl-3 pr-8
                                       text-[11px] font-bold text-[#1B2559] shadow-sm transition sm:w-[190px]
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
                            class="inline-flex h-9 min-w-0 flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#10B981]
                                   px-3.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669] sm:flex-none
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="calendar-plus" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                            <span class="truncate">Assign Training</span>
                        </button>

                        <button
                            type="button"
                            id="staffDetailExport"
                            class="inline-flex h-9 min-w-0 flex-1 items-center justify-center gap-1.5 rounded-lg bg-[#64748B]
                                   px-3.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#475569] sm:flex-none
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#64748B]/40"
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
        </div>
    </main>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const staffMembers = @json($directoryData);
            const directoryView = document.getElementById('directoryView');
            const staffDetailView = document.getElementById('staffDetailView');
            const directoryPeriod = document.getElementById('directoryAcademicYear');
            const staffInfoButtons = [...document.querySelectorAll('[data-staff-info-open]')];
            const trainingsUrl = @json(route('office-head.trainings'));

            const detailCard = document.getElementById('staffDetailCard');
            const sd = {
                initials: document.getElementById('staffDetailInitials'),
                name: document.getElementById('staffDetailName'),
                meta: document.getElementById('staffDetailMeta'),
                period: document.getElementById('staffDetailPeriod'),
                assign: document.getElementById('staffDetailAssign'),
                export: document.getElementById('staffDetailExport'),
                close: document.getElementById('staffDetailClose'),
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

            const ROLE_ORDER = ['Facilitator', 'Participant', 'Organizer', 'Speaker', 'Documenter'];
            const view = { period: 'FULL', selectedId: null, activeRole: null, activeCategory: null };
            const openIds = new Set();
            let activeIndex = null;
            let activeTrigger = null;

            const el = (tag, className = '', text = '') => {
                const node = document.createElement(tag);

                if (className) node.className = className;
                if (text) node.textContent = text;

                return node;
            };

            const initialsOf = (fullName) => {
                const parts = String(fullName || '').split(/\s+/).filter(Boolean);

                return ((parts[0]?.[0] || '') + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
            };

            const inPeriod = (month, period) => {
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
                .filter((event) => inPeriod(event.month, view.period));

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
                button.addEventListener('click', () => selectEvent(event.id));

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

            const renderEventDetail = (event, member) => {
                const hasEvent = Boolean(event);

                sd.empty.classList.toggle('hidden', hasEvent);
                sd.body.classList.toggle('hidden', !hasEvent);
                sd.clear.classList.toggle('hidden', !hasEvent);

                if (!hasEvent) return;

                const fields = {
                    title: event.title,
                    date: event.dateLabel,
                    role: event.role,
                    office: member.office,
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
                        el('span', 'joined-caret mt-0.5 inline-block text-[10px] text-slate-500', 'â–¸'),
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
                if (activeIndex === null || !staffMembers[activeIndex]) return;

                const member = staffMembers[activeIndex];
                const events = visibleEvents(member);

                sd.initials.textContent = initialsOf(member.name);
                sd.name.textContent = member.name;
                sd.meta.textContent = `${member.office} Office • ${member.role} • ${periodLabel()}`;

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

                if (view.activeRole && !roleCounts[view.activeRole]) view.activeRole = null;
                if (view.activeCategory && !categoryCounts.has(view.activeCategory)) view.activeCategory = null;
                if (view.selectedId !== null && !events.some((event) => event.id === view.selectedId)) view.selectedId = null;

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
                renderEventDetail(events.find((event) => event.id === view.selectedId), member);
            };

            const selectEvent = (id) => {
                view.selectedId = id;
                openIds.add(id);
                render();
            };

            const openStaffDetail = (index, trigger) => {
                activeIndex = Number(index);
                activeTrigger = trigger || null;

                if (!staffMembers[activeIndex]) return;

                view.period = 'FULL';
                view.selectedId = null;
                view.activeRole = null;
                view.activeCategory = null;
                openIds.clear();
                sd.period.value = 'FULL';

                render();

                directoryView?.classList.add('hidden');
                staffDetailView?.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
                detailCard.focus({ preventScroll: true });
            };

            const showDirectory = () => {
                staffDetailView?.classList.add('hidden');
                directoryView?.classList.remove('hidden');

                if (activeTrigger && document.contains(activeTrigger)) {
                    activeTrigger.focus({ preventScroll: true });
                    activeTrigger.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }
            };

            staffInfoButtons.forEach((button) => {
                button.addEventListener('click', () => openStaffDetail(button.dataset.staffIndex, button));
            });

            sd.period.addEventListener('change', () => {
                view.period = sd.period.value;
                render();
            });

            sd.clear.addEventListener('click', () => {
                view.selectedId = null;
                render();
            });

            sd.close.addEventListener('click', showDirectory);

            sd.assign.addEventListener('click', () => {
                const member = activeIndex !== null ? staffMembers[activeIndex] : null;
                const params = new URLSearchParams({ tab: 'assigned-to-staff' });

                if (member) params.set('staff', member.name);

                window.location.href = `${trainingsUrl}?${params.toString()}`;
            });

            sd.export.addEventListener('click', () => window.print());

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && staffDetailView && !staffDetailView.classList.contains('hidden')) {
                    showDirectory();
                }
            });

            /* ---------- Directory table follows the period filter ---------- */
            const roleToColumn = {
                Facilitator: 'facilitated',
                Participant: 'participated',
                Organizer: 'organized',
                Speaker: 'speaker',
            };

            const periodMap = { 'full-year': 'FULL', first: 'SEM1', second: 'SEM2' };

            const refreshDirectory = () => {
                const period = periodMap[directoryPeriod?.value] || 'FULL';

                document.querySelectorAll('[data-directory-row]').forEach((row) => {
                    const opener = row.querySelector('[data-staff-info-open]');
                    const member = staffMembers[Number(opener?.dataset.staffIndex)];

                    if (!member) return;

                    const totals = { total: 0, facilitated: 0, participated: 0, organized: 0, speaker: 0 };

                    member.events.forEach((event) => {
                        if (!inPeriod(event.month, period)) return;

                        totals.total += 1;

                        const column = roleToColumn[event.role];
                        if (column) totals[column] += 1;
                    });

                    Object.entries(totals).forEach(([column, value]) => {
                        const cell = row.querySelector(`[data-cell="${column}"]`);

                        if (cell) cell.textContent = value;
                        row.dataset[column] = value;
                    });
                });
            };

            directoryPeriod?.addEventListener('change', refreshDirectory);
            refreshDirectory();

            /* ---------- Print / export ---------- */
            const exportModal = document.getElementById('directoryPrintExportModal');
            const exportModalButton = document.getElementById('directoryPrintExportButton');
            const exportPeriodLabel = document.getElementById('directoryExportPeriod');
            const exportModalCloseButtons = exportModal?.querySelectorAll('[data-directory-export-close]') ?? [];
            let exportModalOpener = null;

            const closeDirectoryExportModal = () => {
                if (!exportModal) return;

                exportModal.classList.add('hidden');
                exportModal.classList.remove('flex');
                exportModal.setAttribute('aria-hidden', 'true');
                exportModalButton?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
                exportModalOpener?.focus();
            };

            exportModalButton?.addEventListener('click', () => {
                if (!exportModal) return;

                exportModalOpener = exportModalButton;
                exportPeriodLabel.textContent = directoryPeriod?.selectedOptions[0]?.textContent?.trim() || 'Full Year';
                exportModal.classList.remove('hidden');
                exportModal.classList.add('flex');
                exportModal.setAttribute('aria-hidden', 'false');
                exportModalButton.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
                exportModal.querySelector('[data-directory-export-close]')?.focus();
            });

            exportModalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeDirectoryExportModal);
            });

            exportModal?.addEventListener('click', (event) => {
                if (event.target === exportModal) closeDirectoryExportModal();
            });

            exportModal?.addEventListener('keydown', (event) => {
                if (event.key !== 'Tab') return;

                const focusableButtons = [...exportModal.querySelectorAll('button:not([disabled])')];
                const firstButton = focusableButtons[0];
                const lastButton = focusableButtons[focusableButtons.length - 1];

                if (!firstButton || !lastButton) return;

                if (event.shiftKey && document.activeElement === firstButton) {
                    event.preventDefault();
                    lastButton.focus();
                } else if (!event.shiftKey && document.activeElement === lastButton) {
                    event.preventDefault();
                    firstButton.focus();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && exportModal?.getAttribute('aria-hidden') === 'false') {
                    closeDirectoryExportModal();
                }
            });

            document.getElementById('directoryPrintButton')?.addEventListener('click', () => {
                closeDirectoryExportModal();
                window.print();
            });

            document.getElementById('directoryExportButton')?.addEventListener('click', () => {
                closeDirectoryExportModal();

                const rows = [...document.querySelectorAll('[data-directory-row]')];
                const header = ['Name', 'Total Trainings', 'Facilitated', 'Participated', 'Organized', 'Speaker'];
                const bodyRows = rows.map((row) => [
                    row.dataset.name,
                    row.dataset.total,
                    row.dataset.facilitated,
                    row.dataset.participated,
                    row.dataset.organized,
                    row.dataset.speaker,
                ]);
                const escapeCell = (value) => String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                const period = directoryPeriod?.selectedOptions[0]?.textContent?.trim() || 'Full Year';
                const html = `
                    <html xmlns:x="urn:schemas-microsoft-com:office:excel">
                    <head><meta charset="utf-8"></head>
                    <body>
                        <h2>{{ $officeCode }} Staff Directory</h2>
                        <p>Academic period: ${escapeCell(period)}</p>
                        <table border="1">
                            <thead><tr>${header.map((cell) => `<th>${escapeCell(cell)}</th>`).join('')}</tr></thead>
                            <tbody>${bodyRows.map((row) => `<tr>${row.map((cell) => `<td>${escapeCell(cell)}</td>`).join('')}</tr>`).join('')}</tbody>
                        </table>
                    </body>
                    </html>`;

                const blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = '{{ $officeCode }}-staff-directory.xls';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });
        });
    </script>
@endpush
