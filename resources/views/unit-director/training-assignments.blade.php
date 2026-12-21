@extends('layouts.unit-director')

@php
    if (false) {
    $offices = ['ACCA', 'ACES', 'ACLG', 'APC', 'CCES', 'ALTEC'];
    $officeColors = [
        'SDU' => '#1A237E',
        'ACCA' => '#F59E0B',
        'ACES' => '#10B981',
        'ACLG' => '#EF4444',
        'APC' => '#06B6D4',
        'CCES' => '#8B5CF6',
        'ALTEC' => '#F97316',
    ];
    $assignmentOfficeOptions = array_merge(['SDU'], $offices);
    $trainingCategories = [
        'Community Organizing',
        'Peace Education & Advocacy',
        'Cultural Heritage & Arts',
        'Leadership & Governance',
        'Project Management',
        'Environmental Stewardship',
        'Other',
    ];
    $requiredSkillOptions = [
        'Community Organizing',
        'Data Literacy',
        'Facilitation',
        'Grant Writing',
        'Leadership',
        'Monitoring & Evaluation',
        'Peace Education',
        'Project Management',
        'Public Speaking',
        'Stakeholder Engagement',
    ];
    $staffDirectory = [
        ['name' => 'Beatrice G. Solis', 'office' => 'SDU', 'facilitated' => 0, 'participated' => 0, 'organize' => 2, 'speaker' => 0],
        ['name' => 'Victoriano F. Santos', 'office' => 'SDU', 'facilitated' => 0, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Luzviminda M. Diaz', 'office' => 'SDU', 'facilitated' => 0, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Fernando J. Mercado', 'office' => 'ACCA', 'facilitated' => 2, 'participated' => 0, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Ricardo P. Alindayu', 'office' => 'ACCA', 'facilitated' => 0, 'participated' => 0, 'organize' => 3, 'speaker' => 0],
        ['name' => 'Bernadette C. Gonzales', 'office' => 'ACCA', 'facilitated' => 0, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Mark Anthony S. Joven', 'office' => 'ACES', 'facilitated' => 0, 'participated' => 0, 'organize' => 3, 'speaker' => 0],
        ['name' => 'Angela Mae T. Ramirez', 'office' => 'ACES', 'facilitated' => 1, 'participated' => 2, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Paolo Miguel C. Fernandez', 'office' => 'ACES', 'facilitated' => 0, 'participated' => 3, 'organize' => 1, 'speaker' => 0],
        ['name' => 'Jasmine Rose L. Aquino', 'office' => 'ACLG', 'facilitated' => 1, 'participated' => 0, 'organize' => 0, 'speaker' => 1],
        ['name' => 'Ramon B. Villanueva', 'office' => 'ACLG', 'facilitated' => 0, 'participated' => 2, 'organize' => 1, 'speaker' => 0],
        ['name' => 'Cristina P. Dela Rosa', 'office' => 'ACLG', 'facilitated' => 0, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Joshua Emmanuel R. Cruz', 'office' => 'APC', 'facilitated' => 2, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Kimberly Anne S. Garcia', 'office' => 'APC', 'facilitated' => 0, 'participated' => 0, 'organize' => 2, 'speaker' => 0],
        ['name' => 'Daniel P. Mendoza', 'office' => 'APC', 'facilitated' => 0, 'participated' => 2, 'organize' => 0, 'speaker' => 1],
        ['name' => 'Allan Christopher M. Torres', 'office' => 'CCES', 'facilitated' => 1, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Patricia Nicole B. Ramos', 'office' => 'CCES', 'facilitated' => 0, 'participated' => 0, 'organize' => 2, 'speaker' => 0],
        ['name' => 'Erica Jane D. Castillo', 'office' => 'CCES', 'facilitated' => 0, 'participated' => 3, 'organize' => 1, 'speaker' => 0],
        ['name' => 'Michael Angelo G. Perez', 'office' => 'ALTEC', 'facilitated' => 0, 'participated' => 1, 'organize' => 0, 'speaker' => 0],
        ['name' => 'Hannah Grace L. Navarro', 'office' => 'ALTEC', 'facilitated' => 2, 'participated' => 0, 'organize' => 1, 'speaker' => 0],
        ['name' => 'Jerome D. Villanueva', 'office' => 'ALTEC', 'facilitated' => 0, 'participated' => 2, 'organize' => 0, 'speaker' => 0],
    ];
    $sampleCompletionDates = ['2025-11-11', '2026-02-05', '2026-06-03', '2026-09-24'];

    foreach ($staffDirectory as &$staffMember) {
        $roleCounts = [
            'Participant' => $staffMember['participated'],
            'Facilitator' => $staffMember['facilitated'],
            'Speaker' => $staffMember['speaker'],
            'Organizer' => $staffMember['organize'],
            'Host/Emcee' => 0,
            'Documenter' => 0,
        ];
        $staffMember['history'] = [];

        foreach ($roleCounts as $role => $count) {
            for ($index = 0; $index < $count; $index++) {
                $staffMember['history'][] = [
                    'role' => $role,
                    'date' => $sampleCompletionDates[($index + count($staffMember['history'])) % count($sampleCompletionDates)],
                ];
            }
        }
    }
    unset($staffMember);

    $officeStaffOptions = [];
    foreach ($staffDirectory as $staffMember) {
        $officeStaffOptions[$staffMember['office']][] = $staffMember;
    }

    $assignments = [
        [
            'id' => 'assignment-1',
            'title' => 'Disaster Risk Reduction',
            'office' => 'ACCA',
            'status' => 'incomplete',
            'completed' => 0,
            'total' => 1,
            'assigned_date' => 'Jun 3, 2026',
            'due_date' => 'May 12, 2026',
            'notes' => 'Complete the required orientation and submit attendance confirmation.',
            'objectives' => 'Standard competency assignment covering hazard mapping, preparedness planning, and community drills.',
            'venue' => 'ACCA Learning Hall — Annex B',
            'category' => 'Environmental Stewardship',
            'nature' => 'Internal',
            'scope' => 'Local',
            'required_skills' => '—',
            'offices' => ['ACCA'],
            'staff' => [
                ['name' => 'Carlos Miguel V. Tingson', 'office' => 'ACCA', 'role' => 'Participant'],
            ],
        ],
        [
            'id' => 'assignment-4',
            'title' => 'Leadership for Multi-Center Teams',
            'office' => 'ACCA',
            'status' => 'completed',
            'completed' => 1,
            'total' => 1,
            'assigned_date' => 'May 12, 2026',
            'due_date' => 'Jun 12, 2026',
            'notes' => 'All assigned staff completed the training.',
            'objectives' => 'Build practical leadership skills for effective collaboration across multi-center teams.',
            'venue' => 'SDU Conference Hall',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'scope' => 'Regional',
            'required_skills' => 'Communication, team leadership',
            'offices' => ['ACCA'],
            'staff' => [
                ['name' => 'Fernando J. Mercado', 'office' => 'ACCA', 'role' => 'Participant'],
            ],
        ],
    ];
    }
@endphp

@section('title', 'Training Assignments | SDU-STMS')

@push('styles')
    <style>
        .assignment-panel {
            border-top: 5px solid var(--assignment-accent);
        }

        .assignment-scroll {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f1f3f9;
        }

        @media print {
            #sidebar,
            #sidebarOverlay,
            header,
            .no-print,
            [role="dialog"],
            #assignmentFormPanel,
            body > .min-h-screen > div.relative > .relative.z-20 {
                display: none !important;
            }

            body {
                background: #FFFFFF;
            }

            main {
                padding: 0 !important;
            }

            .assignment-print-card {
                border: 1px solid #CBD5E1 !important;
                box-shadow: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <header class="no-print bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex min-w-0 flex-1 items-start gap-3 pr-14 sm:pr-0">
                <x-unit-director-sidebar toggle-only />
                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">Training Assignments</h1>
                    <p class="mt-1 text-[13px] font-semibold leading-snug text-[#1B2559]">
                        Strategically distribute competencies across SDU offices.
                    </p>
                </div>
            </div>

        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <section
            id="assignmentFormPanel"
            class="assignment-print-card mb-5 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-2.5 shadow-sm sm:p-4"
            aria-labelledby="assignmentFormHeading"
        >
            <div class="rounded-lg bg-gradient-to-br from-[#1A237E] to-[#10184F] p-3 sm:p-4">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-white">
                        <h2 id="assignmentFormHeading" class="text-[16px] font-bold">Assign Training</h2>
                        <p class="mt-0.5 text-[10px] text-indigo-100">Create an assignment, choose offices, and select staff to notify.</p>
                    </div>
                    <button
                        type="button"
                        id="assignmentFormCancel"
                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg border border-white/30 bg-white/10 px-3
                               text-[10px] font-bold text-white transition hover:bg-white/20 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-white/60"
                    >
                        <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Cancel
                    </button>
                </div>

                <form id="newAssignmentForm" class="space-y-3">
                    <p id="assignmentFormError" class="hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[10px] font-semibold text-red-700" role="alert"></p>

                    <section class="rounded-lg bg-white p-3.5 sm:p-4" aria-labelledby="assignmentTrainingDetailsHeading">
                        <h3 id="assignmentTrainingDetailsHeading" class="text-[11px] font-bold text-[#1B2559]">Training details</h3>
                        <p class="mt-0.5 text-[9px] text-slate-500">Define what is being assigned. Offices and staff are configured below.</p>

                        <div class="mt-3 space-y-3">
                            <div>
                                <label for="assignmentTitle" class="text-[10px] font-bold text-[#1B2559]">Training name <span class="text-red-500">*</span></label>
                                <input
                                    id="assignmentTitle"
                                    type="text"
                                    required
                                    maxlength="120"
                                    placeholder="Enter formal training title..."
                                    class="mt-1 h-9 w-full rounded-lg border border-slate-300 px-3 text-[10px] text-[#1B2559] outline-none
                                           placeholder:text-slate-400 focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15"
                                >
                            </div>

                            <div>
                                <label for="assignmentObjectives" class="text-[10px] font-bold text-[#1B2559]">Description / Objectives <span class="text-red-500">*</span></label>
                                <textarea
                                    id="assignmentObjectives"
                                    required
                                    rows="2"
                                    maxlength="1000"
                                    placeholder="Describe the goals and expected outcomes..."
                                    class="mt-1 w-full resize-y rounded-lg border border-slate-300 px-3 py-2 text-[10px] text-[#1B2559] outline-none
                                           placeholder:text-slate-400 focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                                <div>
                                    <label for="assignmentCategory" class="text-[10px] font-bold text-[#1B2559]">Category <span class="text-red-500">*</span></label>
                                    <select id="assignmentCategory" required class="mt-1 h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 text-[10px] text-[#1B2559] outline-none focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15">
                                        <option value="">Select category</option>
                                        @foreach ($trainingCategories as $category)
                                            <option value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="assignmentDueDate" class="text-[10px] font-bold text-[#1B2559]">Deadline <span class="text-red-500">*</span></label>
                                    <input id="assignmentDueDate" type="date" required class="mt-1 h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 text-[10px] text-[#1B2559] outline-none focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15">
                                </div>
                                <div>
                                    <label for="assignmentNature" class="text-[10px] font-bold text-[#1B2559]">Nature <span class="text-red-500">*</span></label>
                                    <select id="assignmentNature" required class="mt-1 h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 text-[10px] text-[#1B2559] outline-none focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15">
                                        <option value="">Select nature</option>
                                        <option value="Internal">Internal</option>
                                        <option value="External">External</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="assignmentScope" class="text-[10px] font-bold text-[#1B2559]">Scope <span class="text-red-500">*</span></label>
                                    <select id="assignmentScope" required class="mt-1 h-9 w-full rounded-lg border border-slate-300 bg-white px-2.5 text-[10px] text-[#1B2559] outline-none focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15">
                                        <option value="">Select scope</option>
                                        <option value="Local">Local</option>
                                        <option value="Regional">Regional</option>
                                        <option value="National">National</option>
                                        <option value="International">International</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="assignmentVenue" class="text-[10px] font-bold text-[#1B2559]">Venue <span class="text-red-500">*</span></label>
                                <input
                                    id="assignmentVenue"
                                    type="text"
                                    required
                                    maxlength="180"
                                    placeholder="Training location or room..."
                                    class="mt-1 h-9 w-full rounded-lg border border-slate-300 px-3 text-[10px] text-[#1B2559] outline-none
                                           placeholder:text-slate-400 focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15"
                                >
                            </div>

                            <fieldset>
                                <legend class="text-[10px] font-bold text-[#1B2559]">Required skills <span class="font-normal text-slate-400">(optional)</span></legend>
                                <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">
                                    @foreach ($requiredSkillOptions as $skill)
                                        <label class="flex min-w-0 items-center gap-1.5 rounded-md px-1 py-1 text-[9px] text-slate-700 hover:bg-slate-50">
                                            <input type="checkbox" name="assignmentSkills[]" value="{{ $skill }}" class="h-3 w-3 shrink-0 rounded border-slate-300 text-[#4318FF] focus:ring-[#4318FF]">
                                            <span>{{ $skill }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>
                    </section>

                    <section class="rounded-lg bg-white p-3.5 sm:p-4" aria-labelledby="assignmentOfficesHeading">
                        <h3 id="assignmentOfficesHeading" class="text-[11px] font-bold text-[#1B2559]">Assigned offices &amp; staff</h3>
                        <p class="mt-0.5 text-[9px] text-slate-500">Select one or more offices, then choose the staff members to assign.</p>

                        <div class="mt-3">
                            <p class="mb-1.5 text-[9px] font-bold text-[#1B2559]">Offices included <span class="text-red-500">*</span></p>
                            <div id="assignmentOfficeOptions" class="assignment-scroll flex gap-2 overflow-x-auto rounded-lg border border-slate-200 p-2" role="group" aria-label="Select offices">
                                @foreach ($assignmentOfficeOptions as $office)
                                    <button
                                        type="button"
                                        data-assignment-office="{{ $office }}"
                                        aria-pressed="false"
                                        class="shrink-0 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[9px] font-bold text-[#1B2559] transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                                    >
                                        {{ $office }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div id="assignmentStaffSelectionPanel" class="mt-4 hidden border-t border-dashed border-slate-200 pt-3">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <h4 class="text-[11px] font-bold text-[#1B2559]">Select staff members</h4>
                                    <p class="mt-0.5 text-[9px] text-slate-500">Search staff, review previous training roles, and choose an assignment role.</p>
                                </div>
                                <span id="assignmentStaffCount" class="rounded-full bg-indigo-50 px-2.5 py-1 text-[9px] font-bold text-indigo-700">Select offices to view staff</span>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <label class="relative min-w-[180px] flex-1">
                                    <span class="sr-only">Search staff by name</span>
                                    <i data-lucide="search" class="pointer-events-none absolute left-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                                    <input
                                        id="assignmentStaffSearch"
                                        type="search"
                                        placeholder="Filter staff..."
                                        class="h-8 w-full rounded-lg border border-slate-300 bg-white pl-8 pr-3 text-[9px] text-[#1B2559]
                                               outline-none placeholder:text-slate-400 focus:border-[#4318FF] focus:ring-2 focus:ring-[#4318FF]/15"
                                    >
                                </label>
                                <button type="button" id="assignmentSelectAllStaff" class="inline-flex h-8 items-center justify-center rounded-lg bg-[#4318FF] px-3 text-[9px] font-bold text-white transition hover:bg-[#3510D6]">
                                    Select all
                                </button>
                                <button type="button" id="assignmentDeselectAllStaff" class="inline-flex h-8 items-center justify-center rounded-lg bg-slate-500 px-3 text-[9px] font-bold text-white transition hover:bg-slate-600">
                                    Deselect all
                                </button>
                            </div>

                            <div class="mt-2 flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-white px-2.5 py-2">
                                <span class="text-[9px] font-bold text-slate-600">Summary by completion date</span>
                                <label class="flex items-center gap-1 text-[9px] text-slate-500">
                                    From
                                    <input id="assignmentDateFrom" type="date" class="h-7 rounded-md border border-slate-300 px-1.5 text-[9px] text-[#1B2559] outline-none focus:border-[#4318FF]">
                                </label>
                                <label class="flex items-center gap-1 text-[9px] text-slate-500">
                                    To
                                    <input id="assignmentDateTo" type="date" class="h-7 rounded-md border border-slate-300 px-1.5 text-[9px] text-[#1B2559] outline-none focus:border-[#4318FF]">
                                </label>
                                <button type="button" id="assignmentResetDateRange" class="h-7 rounded-md bg-[#4318FF] px-2.5 text-[9px] font-bold text-white transition hover:bg-[#3510D6]">
                                    Reset range
                                </button>
                            </div>

                            <div id="assignmentStaffList" class="assignment-scroll mt-2 grid max-h-[430px] grid-cols-1 gap-2 overflow-y-auto rounded-lg border border-slate-200 bg-slate-100 p-2 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6" aria-live="polite">
                                <p class="col-span-full py-5 text-center text-[9px] text-slate-400">Choose office(s) above to list staff here.</p>
                            </div>
                        </div>
                    </section>

                    <button
                        type="submit"
                        class="inline-flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="send" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Assign &amp; Notify Staff
                    </button>
                </form>
            </div>
        </section>

        <section class="assignment-print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">Assignment Board</h2>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        Track training assignments and completion across offices.
                    </p>
                </div>

                <div class="no-print flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    <label class="relative min-w-[180px] flex-1 sm:flex-none">
                        <span class="sr-only">Search assignments</span>
                        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                        <input
                            id="assignmentSearch"
                            type="search"
                            placeholder="Search assignments..."
                            class="h-9 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-[11px] text-[#1B2559]
                                   shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#1A237E]
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                    </label>

                    <label>
                        <span class="sr-only">Filter by office</span>
                        <select
                            id="assignmentOfficeFilter"
                            class="h-9 rounded-lg border border-slate-300 bg-white px-3 text-[11px] font-semibold text-[#1B2559]
                                   shadow-sm outline-none transition focus:border-[#1A237E] focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">All Offices</option>
                            @foreach ($assignmentOfficeOptions as $office)
                                <option value="{{ $office }}">{{ $office }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="relative">
                        <button
                            type="button"
                            id="assignmentExportToggle"
                            aria-expanded="false"
                            aria-controls="assignmentExportMenu"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3
                                   text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Print / Export
                            <i data-lucide="chevron-down" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        </button>
                        <div
                            id="assignmentExportMenu"
                            class="absolute right-0 z-10 mt-1 hidden min-w-40 rounded-lg border border-slate-200 bg-white p-1 shadow-lg"
                        >
                            <button type="button" data-assignment-print class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-[11px] font-semibold text-[#1B2559] hover:bg-slate-50">
                                <i data-lucide="printer" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Print board
                            </button>
                            <button type="button" data-assignment-export class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-[11px] font-semibold text-[#1B2559] hover:bg-slate-50">
                                <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Export Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4">
                <section
                    class="assignment-panel assignment-print-card rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4"
                    style="--assignment-accent: #F59E0B"
                    aria-labelledby="incompleteHeading"
                >
                    <div class="mb-3 flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 id="incompleteHeading" class="text-[14px] font-bold text-[#1B2559]">Assigned training — incomplete</h3>
                            <p class="mt-0.5 text-[10px] text-slate-500">Events with staff still pending completion.</p>
                        </div>
                        <div class="no-print flex items-center gap-2">
                            <span id="incompleteCount" class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-800"></span>
                            <button
                                type="button"
                                id="newAssignmentOpen"
                                class="inline-flex h-8 shrink-0 items-center justify-center gap-1 rounded-lg bg-[#10B981] px-3
                                       text-[10px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                            >
                                <i data-lucide="plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                New Assignment
                            </button>
                        </div>
                    </div>

                    <div class="assignment-scroll overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full min-w-[480px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wide text-[#1B2559]">Event</th>
                                    <th scope="col" class="w-36 px-3 py-2 text-right text-[10px] font-bold uppercase tracking-wide text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody id="incompleteAssignmentsBody"></tbody>
                        </table>
                    </div>
                </section>

                <section
                    class="assignment-panel assignment-print-card rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4"
                    style="--assignment-accent: #10B981"
                    aria-labelledby="completedHeading"
                >
                    <div class="mb-3 flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 id="completedHeading" class="text-[14px] font-bold text-[#1B2559]">Completed training</h3>
                            <p class="mt-0.5 text-[10px] text-slate-500">All assigned staff for these events have completed.</p>
                        </div>
                        <span id="completedCount" class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-800"></span>
                    </div>

                    <div class="assignment-scroll overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full min-w-[480px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-[10px] font-bold uppercase tracking-wide text-[#1B2559]">Event</th>
                                    <th scope="col" class="w-36 px-3 py-2 text-right text-[10px] font-bold uppercase tracking-wide text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody id="completedAssignmentsBody"></tbody>
                        </table>
                    </div>
                </section>
            </div>
        </section>
    </main>

    <div id="assignmentDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6" aria-hidden="true">
        <div class="flex min-h-full items-center justify-center">
            <section class="relative w-full max-w-[680px] rounded-xl border-[3px] border-[#1A237E] bg-white p-4 shadow-2xl sm:p-5" role="dialog" aria-modal="true" aria-labelledby="assignmentDetailsTitle" tabindex="-1">
                <button type="button" data-close-details class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559] hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40" aria-label="Close details">
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
                <h2 id="assignmentDetailsTitle" class="pr-10 text-[16px] font-bold text-[#111827]">Training details</h2>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <section class="rounded-lg border border-slate-200 bg-slate-50 p-3.5" aria-labelledby="detailsTrainingName">
                        <h3 id="detailsTrainingName" class="text-[11px] font-bold text-[#1B2559]"></h3>
                        <dl class="mt-2.5 space-y-2.5">
                            <div>
                                <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Objectives</dt>
                                <dd id="detailsObjectives" class="mt-0.5 text-[9px] font-semibold leading-snug text-[#1B2559]"></dd>
                            </div>
                            <div>
                                <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Venue</dt>
                                <dd id="detailsVenue" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Category</dt>
                                    <dd id="detailsCategory" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                                </div>
                                <div>
                                    <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Deadline</dt>
                                    <dd id="detailsDeadline" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Nature</dt>
                                    <dd id="detailsNature" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                                </div>
                                <div>
                                    <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Scope</dt>
                                    <dd id="detailsScope" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                                </div>
                            </div>
                            <div>
                                <dt class="text-[8px] font-semibold uppercase tracking-wide text-slate-400">Required skills</dt>
                                <dd id="detailsRequiredSkills" class="mt-0.5 text-[9px] font-semibold text-[#1B2559]"></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="min-w-0" aria-labelledby="assignedOfficesHeading">
                        <h3 id="assignedOfficesHeading" class="text-[8px] font-bold uppercase tracking-wide text-slate-500">Assigned office(s)</h3>
                        <div id="detailsOffices" class="mt-1.5 flex flex-wrap gap-1.5 rounded-lg border border-dashed border-slate-300 bg-slate-50 p-2.5"></div>
                        <h3 class="mt-3 text-[11px] font-bold text-[#1B2559]">Assigned staff</h3>
                        <div class="mt-1.5 overflow-x-auto rounded-lg border border-slate-200">
                            <table class="w-full min-w-[300px] border-collapse text-left">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="px-2 py-1.5 text-[8px] font-bold uppercase tracking-wide text-slate-500">Name</th>
                                        <th scope="col" class="px-2 py-1.5 text-[8px] font-bold uppercase tracking-wide text-slate-500">Office</th>
                                        <th scope="col" class="px-2 py-1.5 text-[8px] font-bold uppercase tracking-wide text-slate-500">Role</th>
                                    </tr>
                                </thead>
                                <tbody id="detailsStaff"></tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </section>
        </div>
    </div>

    <div id="assignmentDeleteModal" class="fixed inset-0 z-[60] hidden overflow-y-auto bg-black/60 p-4 sm:p-6" aria-hidden="true">
        <div class="flex min-h-full items-center justify-center">
            <section class="relative w-full max-w-[430px] rounded-xl border-[4px] border-[#1A237E] bg-white p-6 text-left shadow-2xl sm:p-7" role="dialog" aria-modal="true" aria-labelledby="assignmentDeleteTitle" aria-describedby="assignmentDeleteDescription assignmentDeleteHint" tabindex="-1">
                <button
                    type="button"
                    data-close-assignment-delete
                    class="absolute right-4 top-4 inline-flex h-8 w-8 items-center justify-center rounded-md text-[#1B2559] transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
                    aria-label="Close move to recycle bin dialog"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <h2 id="assignmentDeleteTitle" class="pr-10 text-[22px] font-bold leading-tight text-[#1B2559]">
                    Move to Recycle Bin
                </h2>

                <p id="assignmentDeleteDescription" class="mt-4 text-[14px] leading-relaxed text-[#1B2559]">
                    This assignment will be moved to the Recycle Bin.
                </p>
                <p id="assignmentDeleteHint" class="mt-3 text-[13px] leading-relaxed text-slate-500">
                    This assignment will be moved to the Recycle Bin (Reports). You can restore it within 30 days, or remove it permanently from there.
                </p>

                <div class="mt-6 flex flex-wrap justify-end gap-3">
                    <button
                        type="button"
                        data-close-assignment-delete
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#4C1DFF] px-4 text-[13px] font-bold text-white shadow-sm
                               transition hover:bg-[#3D14D6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4C1DFF]/40"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        Cancel
                    </button>
                    <button
                        type="button"
                        id="assignmentDeleteConfirm"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#F2545B] px-4 text-[13px] font-bold text-white shadow-sm
                               transition hover:bg-[#DE3F46] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#F2545B]/40"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Move to Recycle Bin
                    </button>
                </div>
            </section>
        </div>
    </div>

    <div id="assignmentToast" class="pointer-events-none fixed bottom-5 right-5 z-[60] hidden max-w-sm items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-3 text-[12px] font-semibold text-[#1B2559] shadow-xl" role="status" aria-live="polite">
        <i data-lucide="circle-check" class="h-4 w-4 shrink-0 text-emerald-600" aria-hidden="true"></i>
        <span id="assignmentToastText"></span>
    </div>

    <script>
        (() => {
            const assignments = @json($assignments);
            const officeColors = @json($officeColors);
            const officeStaffOptions = @json($officeStaffOptions);
            const csrfToken = @json(csrf_token());
            const storeAssignmentUrl = @json(route('unit-director.assignments.store'));
            const deleteAssignmentUrlTemplate = @json(route('unit-director.assignments.destroy', ['assignment' => '__ID__']));
            const search = document.getElementById('assignmentSearch');
            const officeFilter = document.getElementById('assignmentOfficeFilter');
            const incompleteBody = document.getElementById('incompleteAssignmentsBody');
            const completedBody = document.getElementById('completedAssignmentsBody');
            const incompleteCount = document.getElementById('incompleteCount');
            const completedCount = document.getElementById('completedCount');
            const assignmentFormPanel = document.getElementById('assignmentFormPanel');
            const assignmentForm = document.getElementById('newAssignmentForm');
            const assignmentFormError = document.getElementById('assignmentFormError');
            const assignmentOfficeOptions = document.getElementById('assignmentOfficeOptions');
            const assignmentStaffSelectionPanel = document.getElementById('assignmentStaffSelectionPanel');
            const assignmentStaffList = document.getElementById('assignmentStaffList');
            const assignmentStaffCount = document.getElementById('assignmentStaffCount');
            const assignmentStaffSearch = document.getElementById('assignmentStaffSearch');
            const assignmentDateFrom = document.getElementById('assignmentDateFrom');
            const assignmentDateTo = document.getElementById('assignmentDateTo');
            const detailsModal = document.getElementById('assignmentDetailsModal');
            const deleteModal = document.getElementById('assignmentDeleteModal');
            const deleteDescription = document.getElementById('assignmentDeleteDescription');
            const exportToggle = document.getElementById('assignmentExportToggle');
            const exportMenu = document.getElementById('assignmentExportMenu');
            const toast = document.getElementById('assignmentToast');
            const toastText = document.getElementById('assignmentToastText');
            const selectedOffices = new Set();
            const selectedStaff = new Map();
            const assignmentStaffRoles = new Map();
            const assignmentRoleOptions = ['Participant', 'Facilitator', 'Speaker', 'Organizer', 'Host/Emcee', 'Documenter'];
            let toastTimer;
            let pendingDeleteAssignment = null;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);

            const escapeCsv = (value) => `"${String(value ?? '').replace(/"/g, '""')}"`;
            const officePillTemplate = (office) => {
                const color = officeColors[office] || '#64748B';
                return `<span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-[9px] font-bold"
                    style="color:${color};border-color:${color};background-color:${color}1A">
                    <i data-lucide="building-2" class="h-3 w-3" aria-hidden="true"></i>${escapeHtml(office)}
                </span>`;
            };
            const getFilteredAssignments = () => {
                const query = search.value.trim().toLowerCase();
                const office = officeFilter.value;

                return assignments.filter((assignment) => {
                    const offices = assignment.offices || [assignment.office];
                    const matchesOffice = !office || offices.includes(office);
                    const searchable = `${assignment.title} ${offices.join(' ')} ${assignment.notes}`.toLowerCase();
                    return matchesOffice && (!query || searchable.includes(query));
                });
            };

            const rowTemplate = (assignment) => `
                <tr class="border-t border-slate-100 transition-colors hover:bg-[#FAFBFF]">
                    <td class="px-3 py-2.5">
                        <p class="text-[11px] font-bold text-[#1B2559]">${escapeHtml(assignment.title)}</p>
                        <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-[9px] text-slate-500">
                            ${(assignment.offices || [assignment.office]).map(officePillTemplate).join('')}
                            <span>${escapeHtml(assignment.completed)} of ${escapeHtml(assignment.total)} staff complete</span>
                        </div>
                    </td>
                    <td class="px-2 py-2.5">
                        <div class="flex items-center justify-end gap-1.5">
                            <button type="button" data-assignment-details="${escapeHtml(assignment.id)}" aria-label="View details for ${escapeHtml(assignment.title)}" title="View details" class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-[#4318FF] px-2 text-[9px] font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40">
                                <i data-lucide="eye" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Details
                            </button>
                            <button type="button" data-assignment-delete="${escapeHtml(assignment.id)}" aria-label="Delete ${escapeHtml(assignment.title)}" title="Delete assignment" class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-[#EF4444] px-2 text-[9px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF4444]/40">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>`;

            const emptyRow = (message) => `
                <tr><td colspan="2" class="px-3 py-8 text-center text-[11px] text-slate-500">
                    <span class="mx-auto mb-1 flex h-8 w-8 items-center justify-center rounded-full bg-slate-100">
                        <i data-lucide="inbox" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    ${message}
                </td></tr>`;

            const render = () => {
                const filtered = getFilteredAssignments();
                const incomplete = filtered.filter((assignment) => assignment.status === 'incomplete');
                const completed = filtered.filter((assignment) => assignment.status === 'completed');

                incompleteBody.innerHTML = incomplete.length
                    ? incomplete.map(rowTemplate).join('')
                    : emptyRow('No incomplete assignments match your filters.');
                completedBody.innerHTML = completed.length
                    ? completed.map(rowTemplate).join('')
                    : emptyRow('No completed assignments match your filters.');
                incompleteCount.textContent = `${incomplete.length} ${incomplete.length === 1 ? 'assignment' : 'assignments'}`;
                completedCount.textContent = `${completed.length} ${completed.length === 1 ? 'assignment' : 'assignments'}`;

                if (window.lucide) window.lucide.createIcons();
            };

            const showToast = (message) => {
                toastText.textContent = message;
                toast.classList.remove('hidden');
                toast.classList.add('flex');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(() => {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 2600);
            };

            const renderOfficeOptions = () => {
                assignmentOfficeOptions.querySelectorAll('[data-assignment-office]').forEach((button) => {
                    const office = button.dataset.assignmentOffice;
                    const selected = selectedOffices.has(office);
                    button.setAttribute('aria-pressed', String(selected));
                    button.style.color = selected ? '#1A237E' : '#1B2559';
                    button.style.borderColor = selected ? '#1A237E' : '#E2E8F0';
                    button.style.backgroundColor = selected ? '#EEF2FF' : '#F8FAFC';
                });
            };

            const getStaffHistory = (staff) => {
                const from = assignmentDateFrom.value;
                const to = assignmentDateTo.value;

                return (staff.history || []).filter((record) =>
                    (!from || record.date >= from) && (!to || record.date <= to)
                );
            };

            const getVisibleStaffOptions = () => {
                const query = assignmentStaffSearch.value.trim().toLowerCase();

                return Array.from(selectedOffices).flatMap((office) => officeStaffOptions[office] || [])
                    .map((staff) => ({ ...staff, filteredHistory: getStaffHistory(staff) }))
                    .filter((staff) => {
                        const matchesName = !query || staff.name.toLowerCase().includes(query);
                        const hasDateRange = assignmentDateFrom.value || assignmentDateTo.value;
                        return matchesName && (!hasDateRange || staff.filteredHistory.length > 0);
                    });
            };

            const renderStaffOptions = () => {
                const staffOptions = getVisibleStaffOptions();
                assignmentStaffSelectionPanel.classList.toggle('hidden', selectedOffices.size === 0);
                assignmentStaffCount.textContent = selectedOffices.size
                    ? `${selectedStaff.size} selected · ${staffOptions.length} available`
                    : 'Select offices to view staff';

                if (!staffOptions.length) {
                    assignmentStaffList.innerHTML = selectedOffices.size
                        ? '<p class="col-span-full py-5 text-center text-[9px] text-slate-400">No staff match the selected offices and filters.</p>'
                        : '<p class="col-span-full py-5 text-center text-[9px] text-slate-400">Choose office(s) above to list staff here.</p>';
                    return;
                }

                assignmentStaffList.innerHTML = staffOptions.map((staff) => {
                    const key = `${staff.office}:${staff.name}`;
                    const selected = selectedStaff.has(key);
                    const selectedRole = selectedStaff.get(key)?.role || assignmentStaffRoles.get(key) || 'Participant';
                    const roles = assignmentRoleOptions.map((role) => {
                        const count = staff.filteredHistory.filter((record) => record.role === role).length;
                        return `<tr class="border-t border-slate-100">
                            <td class="px-2 py-1 text-[8px] text-slate-600">${escapeHtml(role)}</td>
                            <td class="px-2 py-1 text-right text-[8px] font-bold text-[#1B2559]">${count}</td>
                        </tr>`;
                    }).join('');

                    return `
                        <article class="min-w-0 rounded-lg border border-slate-200 bg-white p-2.5 shadow-sm">
                            <div class="flex min-w-0 items-start justify-between gap-1.5">
                                <div class="min-w-0">
                                    <h5 class="truncate text-[9px] font-bold text-[#1B2559]" title="${escapeHtml(staff.name)}">${escapeHtml(staff.name)}</h5>
                                    <span class="mt-0.5 block text-[8px] font-semibold text-slate-500">${escapeHtml(staff.office)}</span>
                                </div>
                                <button
                                    type="button"
                                    data-toggle-assignment-staff
                                    data-office="${escapeHtml(staff.office)}"
                                    data-staff-name="${escapeHtml(staff.name)}"
                                    aria-pressed="${selected}"
                                    class="inline-flex h-6 shrink-0 items-center justify-center gap-1 rounded-md border px-1.5 text-[8px] font-semibold transition
                                           ${selected ? 'border-[#4318FF] bg-[#4318FF] text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-[#4318FF] hover:text-[#4318FF]'}"
                                >
                                    ${selected ? '<i data-lucide="check" class="h-3 w-3" aria-hidden="true"></i> Selected' : 'Tap card'}
                                </button>
                            </div>
                            <div class="mt-2 overflow-hidden rounded-md border border-slate-200">
                                <table class="w-full border-collapse text-left">
                                    <thead class="bg-slate-100">
                                        <tr>
                                            <th scope="col" class="px-2 py-1 text-[7px] font-bold uppercase tracking-wide text-slate-500">Role</th>
                                            <th scope="col" class="px-2 py-1 text-right text-[7px] font-bold uppercase tracking-wide text-slate-500">Past trainings (${staff.filteredHistory.length})</th>
                                        </tr>
                                    </thead>
                                    <tbody>${roles}</tbody>
                                </table>
                            </div>
                            <label class="mt-2 block">
                                <span class="text-[8px] font-bold text-[#1B2559]">Role for this assignment</span>
                                <select data-assignment-role data-office="${escapeHtml(staff.office)}" data-staff-name="${escapeHtml(staff.name)}" class="mt-1 h-7 w-full rounded-md border border-slate-300 bg-white px-2 text-[8px] text-[#1B2559] outline-none focus:border-[#4318FF]">
                                    ${assignmentRoleOptions.map((role) => `<option value="${escapeHtml(role)}" ${role === selectedRole ? 'selected' : ''}>${escapeHtml(role)}</option>`).join('')}
                                </select>
                            </label>
                        </article>`;
                }).join('');

                if (window.lucide) window.lucide.createIcons();
            };

            const closeAssignmentForm = (reset = true) => {
                assignmentFormPanel.classList.add('hidden');
                document.getElementById('newAssignmentOpen').classList.remove('hidden');
                if (reset) {
                    assignmentForm.reset();
                    selectedOffices.clear();
                    selectedStaff.clear();
                    assignmentStaffRoles.clear();
                    assignmentStaffSearch.value = '';
                    assignmentDateFrom.value = '';
                    assignmentDateTo.value = '';
                    assignmentFormError.textContent = '';
                    assignmentFormError.classList.add('hidden');
                    renderOfficeOptions();
                    renderStaffOptions();
                }
            };

            const openAssignmentForm = () => {
                assignmentFormPanel.classList.remove('hidden');
                document.getElementById('newAssignmentOpen').classList.add('hidden');
                assignmentFormPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                window.setTimeout(() => document.getElementById('assignmentTitle').focus(), 200);
            };

            const openModal = (modal) => {
                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('scroll-locked');
                modal.querySelector('[role="dialog"]')?.focus({ preventScroll: true });
            };

            const closeModal = (modal) => {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                if (detailsModal.classList.contains('hidden') && deleteModal.classList.contains('hidden')) {
                    document.body.classList.remove('scroll-locked');
                }
            };

            const openDeleteModal = (assignment) => {
                pendingDeleteAssignment = assignment;
                deleteDescription.textContent = `Move "${assignment.title}" off the Assignment Board into the Recycle Bin?`;
                openModal(deleteModal);
            };

            document.querySelectorAll('[data-close-assignment-delete]').forEach((button) => {
                button.addEventListener('click', () => closeModal(deleteModal));
            });

            document.getElementById('assignmentDeleteConfirm').addEventListener('click', async () => {
                if (!pendingDeleteAssignment) {
                    closeModal(deleteModal);
                    return;
                }

                try {
                    const response = await fetch(deleteAssignmentUrlTemplate.replace('__ID__', pendingDeleteAssignment.id), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to delete assignment.');
                        return;
                    }

                    const index = assignments.indexOf(pendingDeleteAssignment);
                    if (index !== -1) {
                        assignments.splice(index, 1);
                    }

                    pendingDeleteAssignment = null;
                    closeModal(deleteModal);
                    render();
                    showToast(data.message || 'Assignment moved to the Recycle Bin.');
                } catch (error) {
                    showToast('Unable to delete assignment.');
                }
            });

            document.getElementById('newAssignmentOpen').addEventListener('click', openAssignmentForm);
            document.getElementById('assignmentFormCancel').addEventListener('click', () => closeAssignmentForm());
            document.querySelectorAll('[data-close-details]').forEach((button) => {
                button.addEventListener('click', () => closeModal(detailsModal));
            });

            detailsModal.addEventListener('click', (event) => {
                if (event.target === detailsModal) closeModal(detailsModal);
            });

            deleteModal.addEventListener('click', (event) => {
                if (event.target === deleteModal) closeModal(deleteModal);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    if (!deleteModal.classList.contains('hidden')) closeModal(deleteModal);
                    if (!detailsModal.classList.contains('hidden')) closeModal(detailsModal);
                    exportMenu.classList.add('hidden');
                    exportToggle.setAttribute('aria-expanded', 'false');
                }
            });

            exportToggle.addEventListener('click', () => {
                const open = exportMenu.classList.toggle('hidden') === false;
                exportToggle.setAttribute('aria-expanded', String(open));
            });

            document.addEventListener('click', (event) => {
                if (!exportMenu.contains(event.target) && !exportToggle.contains(event.target)) {
                    exportMenu.classList.add('hidden');
                    exportToggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.querySelector('[data-assignment-print]').addEventListener('click', async () => {
                exportMenu.classList.add('hidden');
                exportToggle.setAttribute('aria-expanded', 'false');
                const board = [...document.querySelectorAll('.assignment-print-card')]
                    .find((card) => card.querySelector('#incompleteAssignmentsBody'));
                await window.StmsExport.printContent(
                    'Training Assignments Report',
                    board,
                    window.StmsExport.generatedMeta('Assignment Board')
                );
            });

            document.querySelector('[data-assignment-export]').addEventListener('click', async () => {
                const filtered = getFilteredAssignments();
                const headers = ['Training / Event', 'Office', 'Status', 'Staff Completed', 'Staff Total', 'Assigned Date', 'Due Date', 'Instructions'];
                const rows = filtered.map((assignment) => [
                    assignment.title,
                    (assignment.offices || [assignment.office]).join(', '),
                    assignment.status,
                    assignment.completed,
                    assignment.total,
                    assignment.assigned_date,
                    assignment.due_date,
                    assignment.notes,
                ]);

                await window.StmsExport.downloadExcel(
                    'training-assignments',
                    'Training Assignments Report',
                    headers,
                    rows,
                    window.StmsExport.generatedMeta('Assignment Board')
                );

                exportMenu.classList.add('hidden');
                exportToggle.setAttribute('aria-expanded', 'false');
                showToast('Filtered assignments exported.');
            });

            assignmentOfficeOptions.addEventListener('click', (event) => {
                const button = event.target.closest('[data-assignment-office]');
                if (!button) return;

                const office = button.dataset.assignmentOffice;
                if (selectedOffices.has(office)) {
                    selectedOffices.delete(office);
                    const prefix = `${office}:`;
                    Array.from(selectedStaff.keys()).forEach((key) => {
                        if (key.startsWith(prefix)) selectedStaff.delete(key);
                    });
                    Array.from(assignmentStaffRoles.keys()).forEach((key) => {
                        if (key.startsWith(prefix)) assignmentStaffRoles.delete(key);
                    });
                } else {
                    selectedOffices.add(office);
                }

                renderOfficeOptions();
                renderStaffOptions();
                assignmentFormError.classList.add('hidden');
            });

            assignmentStaffList.addEventListener('click', (event) => {
                const button = event.target.closest('[data-toggle-assignment-staff]');
                if (!button) return;

                const member = (officeStaffOptions[button.dataset.office] || [])
                    .find((staff) => staff.name === button.dataset.staffName);
                if (!member) return;

                const key = `${member.office}:${member.name}`;
                if (selectedStaff.has(key)) {
                    selectedStaff.delete(key);
                } else {
                    selectedStaff.set(key, {
                        name: member.name,
                        office: member.office,
                        role: assignmentStaffRoles.get(key) || 'Participant',
                    });
                }

                renderStaffOptions();
                assignmentFormError.classList.add('hidden');
            });

            assignmentStaffList.addEventListener('change', (event) => {
                const select = event.target.closest('[data-assignment-role]');
                if (!select) return;

                const key = `${select.dataset.office}:${select.dataset.staffName}`;
                assignmentStaffRoles.set(key, select.value);
                const selectedMember = selectedStaff.get(key);
                if (selectedMember) selectedMember.role = select.value;
            });

            assignmentStaffSearch.addEventListener('input', renderStaffOptions);
            assignmentDateFrom.addEventListener('change', renderStaffOptions);
            assignmentDateTo.addEventListener('change', renderStaffOptions);
            document.getElementById('assignmentResetDateRange').addEventListener('click', () => {
                assignmentDateFrom.value = '';
                assignmentDateTo.value = '';
                renderStaffOptions();
            });

            document.getElementById('assignmentSelectAllStaff').addEventListener('click', () => {
                getVisibleStaffOptions().forEach((member) => {
                    const key = `${member.office}:${member.name}`;
                    const role = assignmentStaffRoles.get(key) || 'Participant';
                    assignmentStaffRoles.set(key, role);
                    selectedStaff.set(key, { name: member.name, office: member.office, role });
                });
                renderStaffOptions();
                assignmentFormError.classList.add('hidden');
            });

            document.getElementById('assignmentDeselectAllStaff').addEventListener('click', () => {
                getVisibleStaffOptions().forEach((member) => {
                    selectedStaff.delete(`${member.office}:${member.name}`);
                });
                renderStaffOptions();
            });

            assignmentForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const dueDate = document.getElementById('assignmentDueDate').value;
                const title = document.getElementById('assignmentTitle').value.trim();
                const offices = Array.from(selectedOffices);
                const staff = Array.from(selectedStaff.values());
                const objectives = document.getElementById('assignmentObjectives').value.trim();
                const category = document.getElementById('assignmentCategory').value;
                const nature = document.getElementById('assignmentNature').value;
                const scope = document.getElementById('assignmentScope').value;
                const venue = document.getElementById('assignmentVenue').value.trim();
                const requiredSkills = Array.from(assignmentForm.querySelectorAll('input[name="assignmentSkills[]"]:checked'))
                    .map((input) => input.value);

                if (!offices.length || !staff.length) {
                    assignmentFormError.textContent = !offices.length
                        ? 'Select at least one office before creating the assignment.'
                        : 'Select at least one staff member to assign.';
                    assignmentFormError.classList.remove('hidden');
                    assignmentFormError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                const staffPayload = staff.map((member) => {
                    const option = (officeStaffOptions[member.office] || []).find((item) => item.name === member.name);
                    return { user_id: option?.id, role: member.role || 'Participant' };
                }).filter((item) => item.user_id);

                if (!staffPayload.length) {
                    assignmentFormError.textContent = 'Unable to match selected staff to active accounts.';
                    assignmentFormError.classList.remove('hidden');
                    return;
                }

                try {
                    const response = await fetch(storeAssignmentUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            title,
                            description: objectives,
                            category,
                            deadline: dueDate,
                            nature,
                            scope,
                            venue,
                            skills: requiredSkills,
                            staff: staffPayload,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const firstError = Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to create assignment.';
                        assignmentFormError.textContent = firstError;
                        assignmentFormError.classList.remove('hidden');
                        return;
                    }

                    search.value = '';
                    officeFilter.value = '';
                    closeAssignmentForm();
                    showToast(data.message || `${title} assigned to ${staffPayload.length} staff.`);
                    window.setTimeout(() => window.location.reload(), 450);
                } catch (error) {
                    assignmentFormError.textContent = 'Unable to create assignment.';
                    assignmentFormError.classList.remove('hidden');
                }
            });

            document.addEventListener('click', (event) => {
                const detailsButton = event.target.closest('[data-assignment-details]');
                const deleteButton = event.target.closest('[data-assignment-delete]');

                if (detailsButton) {
                    const assignment = assignments.find((item) => String(item.id) === String(detailsButton.dataset.assignmentDetails));
                    if (!assignment) return;

                    document.getElementById('detailsTrainingName').textContent = assignment.title;
                    document.getElementById('detailsObjectives').textContent = assignment.objectives || assignment.notes || '—';
                    document.getElementById('detailsVenue').textContent = assignment.venue || '—';
                    document.getElementById('detailsCategory').textContent = assignment.category || '—';
                    document.getElementById('detailsDeadline').textContent = assignment.due_date || '—';
                    document.getElementById('detailsNature').textContent = assignment.nature || '—';
                    document.getElementById('detailsScope').textContent = assignment.scope || '—';
                    document.getElementById('detailsRequiredSkills').textContent = assignment.required_skills || '—';

                    const assignedOffices = assignment.offices || [assignment.office];
                    document.getElementById('detailsOffices').innerHTML = assignedOffices.length
                        ? assignedOffices.map(officePillTemplate).join('')
                        : '<span class="text-[9px] text-slate-400">No offices assigned</span>';

                    const staff = assignment.staff || [];
                    document.getElementById('detailsStaff').innerHTML = staff.length
                        ? staff.map((member) => `
                            <tr class="border-t border-slate-100">
                                <td class="px-2 py-1.5 text-[8px] font-semibold text-[#1B2559]">${escapeHtml(member.name)}</td>
                                <td class="px-2 py-1.5 text-[8px] text-slate-500">${escapeHtml(member.office)}</td>
                                <td class="px-2 py-1.5 text-[8px] text-slate-500">${escapeHtml(member.role)}</td>
                            </tr>`).join('')
                        : '<tr><td colspan="3" class="px-2 py-4 text-center text-[9px] text-slate-400">No staff assigned yet.</td></tr>';

                    if (window.lucide) window.lucide.createIcons();
                    openModal(detailsModal);
                    return;
                }

                if (deleteButton) {
                    const assignment = assignments.find((item) => String(item.id) === String(deleteButton.dataset.assignmentDelete));
                    if (!assignment) return;

                    openDeleteModal(assignment);
                }
            });

            search.addEventListener('input', render);
            officeFilter.addEventListener('change', render);
            renderOfficeOptions();
            renderStaffOptions();
            render();

            /* Prefill from Directories / Find Staff "Assign Training" links. */
            const params = new URLSearchParams(window.location.search);
            const prefillOffice = params.get('office');
            const prefillStaffRaw = params.get('staff');
            const prefillStaffNames = prefillStaffRaw
                ? prefillStaffRaw.split(',').map((name) => name.trim()).filter(Boolean)
                : [];

            if (prefillOffice || prefillStaffNames.length) {
                openAssignmentForm();

                const selectOffice = (office) => {
                    if (!office) return;
                    const officeButton = assignmentOfficeOptions.querySelector(`[data-assignment-office="${office}"]`);
                    if (officeButton && officeButton.getAttribute('aria-pressed') !== 'true') {
                        officeButton.click();
                    }
                };

                if (prefillOffice) selectOffice(prefillOffice);

                prefillStaffNames.forEach((staffName) => {
                    let office = prefillOffice;

                    if (!office) {
                        const match = Object.entries(officeStaffOptions)
                            .find(([, members]) => (members || []).some((member) => member.name === staffName));
                        office = match?.[0] ?? null;
                    }

                    if (!office) return;

                    selectOffice(office);

                    const staffButton = [...assignmentStaffList.querySelectorAll('[data-toggle-assignment-staff]')]
                        .find((button) => button.dataset.office === office && button.dataset.staffName === staffName);
                    staffButton?.click();
                });

                history.replaceState({}, '', window.location.pathname);
            }
        })();
    </script>
@endsection
