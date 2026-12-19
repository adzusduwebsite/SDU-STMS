@extends('layouts.office-head')

@section('title', 'My Trainings | SDU-STMS')

@push('styles')
    @vite('resources/css/office-head/trainings.css')
@endpush

@section('content')
    @php
        if (false) {
        $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
        $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

        $trainingRoles = ['Participant', 'Facilitator', 'Organizer', 'Speaker', 'Host/Emcee', 'Documenter'];

        $trainingCategories = [
            'Peace Education & Advocacy',
            'Cultural Heritage & Arts',
            'Leadership & Governance',
            'Project Management',
            'Environmental Stewardship',
            'Other',
        ];
        $trainingCompetencies = [
            'Community Facilitation',
            'Digital Records Handling',
            'Program Evaluation',
            'Project Planning',
            'Volunteer Coordination',
        ];
        $trainingKnowledgeAreas = [
            'Community Development',
            'Cultural Heritage Documentation',
            'Environmental Policy Basics',
            'Records Management',
        ];

        $trainings = [
            [
                'title' => 'Livelihood Program Design Workshop',
                'date' => 'Jun 3, 2026',
                'start_date' => 'Jun 3, 2026',
                'end_date' => 'Jun 3, 2026',
                'role' => 'Documenter',
                'type' => 'Conducted',
                'category' => 'Peace Education & Advocacy',
                'venue' => 'Community Learning Center',
                'nature' => 'Internal',
                'scope' => 'Local',
                'status' => 'Completed',
                'description' => 'Hands-on workshop on designing sustainable livelihood programs for partner communities.',
                'record_created' => 'Jun 5, 2026',
                'files_summary' => '3 files (1 Document, 2 Images)',
            ],
            [
                'title' => 'Leadership for Multi-Center Teams',
                'date' => 'Jul 10, 2024',
                'start_date' => 'Jul 10, 2024',
                'end_date' => 'Jul 11, 2024',
                'role' => 'Organizer',
                'type' => 'Conducted',
                'category' => 'Cultural Heritage & Arts',
                'venue' => 'ADZU Main Campus',
                'nature' => 'Internal',
                'scope' => 'Local',
                'status' => 'Completed',
                'description' => 'Leadership formation sessions for multi-center team coordinators.',
                'record_created' => 'Jul 12, 2024',
                'files_summary' => '1 file (1 Certificate)',
            ],
            [
                'title' => 'Digital Records and Analytics Training',
                'date' => 'Aug 17, 2025',
                'start_date' => 'Aug 17, 2025',
                'end_date' => 'Aug 18, 2025',
                'role' => 'Documenter',
                'type' => 'Attended',
                'category' => 'Leadership & Governance',
                'venue' => 'SDU AVR',
                'nature' => 'External',
                'scope' => 'Regional',
                'status' => 'Completed',
                'description' => 'Training on digital record keeping, dashboards, and reporting analytics.',
                'record_created' => 'Aug 19, 2025',
                'files_summary' => '2 files (1 Document, 1 Image)',
            ],
            [
                'title' => 'Volunteer Coordination Fundamentals',
                'date' => 'Sep 24, 2026',
                'start_date' => 'Sep 24, 2026',
                'end_date' => 'Sep 25, 2026',
                'role' => 'Organizer',
                'type' => 'Attended',
                'category' => 'Other',
                'venue' => 'Community Learning Center',
                'nature' => 'Internal',
                'scope' => 'Local',
                'status' => 'Completed',
                'description' => 'Foundations of volunteer recruitment, scheduling, and engagement.',
                'record_created' => 'Sep 26, 2026',
                'files_summary' => '3 files (1 Document, 2 Images)',
            ],
            [
                'title' => 'Stakeholder Engagement Simulation',
                'date' => 'Oct 4, 2024',
                'start_date' => 'Oct 4, 2024',
                'end_date' => 'Oct 4, 2024',
                'role' => 'Documenter',
                'type' => 'Attended',
                'category' => 'Project Management',
                'venue' => 'SDU Conference Hall',
                'nature' => 'External',
                'scope' => 'National',
                'status' => 'Completed',
                'description' => 'Simulation exercise on managing stakeholder expectations across projects.',
                'record_created' => 'Oct 6, 2024',
                'files_summary' => '1 file (1 Certificate)',
            ],
            [
                'title' => 'Program Evaluation in Practice',
                'date' => 'Nov 11, 2025',
                'start_date' => 'Nov 11, 2025',
                'end_date' => 'Nov 12, 2025',
                'role' => 'Organizer',
                'type' => 'Attended',
                'category' => 'Environmental Stewardship',
                'venue' => 'ADZU Main Campus',
                'nature' => 'External',
                'scope' => 'Regional',
                'status' => 'Completed',
                'description' => 'Applied evaluation methods for measuring program outcomes and impact.',
                'record_created' => 'Nov 13, 2025',
                'files_summary' => '2 files (1 Document, 1 Image)',
            ],
        ];

        $staffMembers = [
            $displayName,
            'Elena Mae R. Castro',
            'Gabriel H. Luna',
        ];

        $assignmentRoles = ['Participant', 'Facilitator', 'Organizer', 'Speaker', 'Host/Emcee', 'Documenter'];
        }
    @endphp

    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        My Trainings
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Your joined trainings, Director assignments, and certificate files ({{ $displayName }}).
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 px-4 pb-12 pt-2 sm:px-6 lg:px-8">

        <!-- Section tabs -->
        <div
            class="no-print mt-2 flex flex-wrap items-center gap-2 py-2"
            role="tablist"
            aria-label="My trainings sections"
        >
            <button
                type="button"
                role="tab"
                id="tab-my-trainings"
                aria-controls="panel-my-trainings"
                aria-selected="true"
                tabindex="0"
                data-tab="my-trainings"
                class="tab-button inline-flex h-7 items-center rounded-lg border px-3 text-[11px] font-bold
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
            >
                My Trainings
            </button>

            <button
                type="button"
                role="tab"
                id="tab-assigned-trainings"
                aria-controls="panel-assigned-trainings"
                aria-selected="false"
                tabindex="-1"
                data-tab="assigned-trainings"
                class="tab-button inline-flex h-7 items-center rounded-lg border px-3 text-[11px] font-bold
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
            >
                Assigned Trainings
            </button>

            <button
                type="button"
                role="tab"
                id="tab-assigned-to-staff"
                aria-controls="panel-assigned-to-staff"
                aria-selected="false"
                tabindex="-1"
                data-tab="assigned-to-staff"
                class="tab-button inline-flex h-7 items-center rounded-lg border px-3 text-[11px] font-bold
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
            >
                Assigned to my staff
            </button>

            <button
                type="button"
                role="tab"
                id="tab-uploaded-files"
                aria-controls="panel-uploaded-files"
                aria-selected="false"
                tabindex="-1"
                data-tab="uploaded-files"
                class="tab-button inline-flex h-7 items-center rounded-lg border px-3 text-[11px] font-bold
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
            >
                Uploaded files
            </button>
        </div>

        <!-- My Trainings panel -->
        <section
            id="panel-my-trainings"
            role="tabpanel"
            aria-labelledby="tab-my-trainings"
            data-tab-panel="my-trainings"
            class="print-card mt-4 rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
        >
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Your Trainings
                    </h2>
                    <p class="mt-1 text-xs leading-snug text-slate-500">
                        Joined trainings/events for {{ $displayName }} from {{ $officeCode }} records.
                    </p>
                </div>

                <div class="no-print flex shrink-0 flex-wrap items-center gap-2">
                    <button
                        type="button"
                        id="printButton"
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#64748B] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#475569] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#64748B]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                        Print
                    </button>

                    <button
                        type="button"
                        id="exportButton"
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i>
                        Export Excel
                    </button>
                </div>
            </div>

            <!-- Add training call-to-action -->
            <button
                type="button"
                data-modal-open="addTrainingModal"
                class="add-training-cta no-print mt-3 flex w-full flex-col items-center justify-center gap-1 rounded-lg
                       border-[#5B5BD6] bg-gradient-to-b from-[#FAFBFF] to-[#EEF2FF] px-4 py-5 text-center
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                aria-label="Add new training"
            >
                <span class="add-training-cta-title text-[16px] font-bold leading-tight">
                    + Add New Training
                </span>
                <span class="add-training-cta-description text-[13px] leading-snug">
                    Record a new training event or course you attended, facilitated, organized, or presented
                </span>
            </button>

            <!-- Filters -->
            <div class="no-print mt-3 flex flex-wrap items-end gap-x-4 gap-y-3">
                <div class="w-full sm:w-[104px]">
                    <label for="filterRole" class="mb-1 block text-[11px] font-bold text-[#1B2559]">Role</label>
                    <div class="relative">
                        <select
                            id="filterRole"
                            class="h-[30px] w-full appearance-none rounded border border-slate-300 bg-white
                                   pl-2 pr-7 text-[11px] text-[#1B2559] shadow-sm transition
                                   hover:border-[#2A35A8] focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">All roles</option>
                            @foreach ($trainingRoles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>
                </div>

                <div class="w-full sm:w-[204px]">
                    <label for="filterCategory" class="mb-1 block text-[11px] font-bold text-[#1B2559]">Category</label>
                    <div class="relative">
                        <select
                            id="filterCategory"
                            class="h-[30px] w-full appearance-none rounded border border-slate-300 bg-white
                                   pl-2 pr-7 text-[11px] text-[#1B2559] shadow-sm transition
                                   hover:border-[#2A35A8] focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">All categories</option>
                            @foreach ($trainingCategories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>
                </div>

                <div class="w-full sm:w-[104px]">
                    <label for="filterNature" class="mb-1 block text-[11px] font-bold text-[#1B2559]">Nature</label>
                    <div class="relative">
                        <select
                            id="filterNature"
                            class="h-[30px] w-full appearance-none rounded border border-slate-300 bg-white
                                   pl-2 pr-7 text-[11px] text-[#1B2559] shadow-sm transition
                                   hover:border-[#2A35A8] focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">All nature</option>
                            <option value="Internal">Internal</option>
                            <option value="External">External</option>
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>
                </div>

                <div class="w-full sm:w-[121px]">
                    <label for="filterRecordType" class="mb-1 block text-[11px] font-bold text-[#1B2559]">Record type</label>
                    <div class="relative">
                        <select
                            id="filterRecordType"
                            class="h-[30px] w-full appearance-none rounded border border-slate-300 bg-white
                                   pl-2 pr-7 text-[11px] text-[#1B2559] shadow-sm transition
                                   hover:border-[#2A35A8] focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">All records</option>
                            <option value="Attended">Attended</option>
                            <option value="Conducted">Conducted</option>
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>
                </div>

                <p class="ml-auto self-end pb-1.5 text-[12px] font-bold text-[#1B2559]">
                    <span id="trainingCount">{{ count($trainings) }}</span> training(s)
                </p>
            </div>

            <!-- Trainings table -->
            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                <table
                    id="trainingsTable"
                    class="training-responsive-table print-table w-full min-w-[1280px] table-fixed border-collapse text-left"
                >
                    {{-- Column widths live here (one place). Percentages share the leftover space;
                         the Action column uses rem so it scales with zoom / text size. --}}
                    <colgroup>
                        <col style="width: 20%">   {{-- Training / Event --}}
                        <col style="width: 10%">   {{-- Date --}}
                        <col style="width: 8%">    {{-- Role --}}
                        <col style="width: 8%">    {{-- Type --}}
                        <col style="width: 15%">   {{-- Category --}}
                        <col style="width: 12%">   {{-- Venue --}}
                        <col style="width: 15%">   {{-- Certificate Files --}}
                        <col class="no-print" style="width: 17rem"> {{-- Action --}}
                    </colgroup>

                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Type</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Certificate Files</th>
                            <th scope="col" class="no-print h-10 border-b border-slate-200 px-3 text-center text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                        </tr>
                    </thead>

                    <tbody id="trainingsBody">
                        @foreach ($trainings as $training)
                            <tr
                                data-training-row
                                data-id="{{ $training['id'] }}"
                                data-files-items="{{ e(json_encode($training['files'])) }}"
                                data-title="{{ $training['title'] }}"
                                data-date="{{ $training['date'] }}"
                                data-start="{{ $training['start_date'] }}"
                                data-end="{{ $training['end_date'] }}"
                                data-role="{{ $training['role'] }}"
                                data-type="{{ $training['type'] }}"
                                data-category="{{ $training['category'] }}"
                                data-venue="{{ $training['venue'] }}"
                                data-nature="{{ $training['nature'] }}"
                                data-scope="{{ $training['scope'] }}"
                                data-status="{{ $training['status'] }}"
                                data-description="{{ $training['description'] }}"
                                data-created="{{ $training['record_created'] }}"
                                data-files="{{ $training['files_summary'] }}"
                                class="border-t border-slate-100 transition-colors odd:bg-white even:bg-slate-50/40 hover:bg-[#F4F7FF]"
                            >
                                <td class="break-words px-3 py-3 align-middle text-[13px] font-semibold leading-[18px] text-[#1B2559]">{{ $training['title'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['date'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['role'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['type'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['category'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['venue'] }}</td>
                                <td class="break-words px-3 py-3 align-middle text-[12px] leading-[18px] text-slate-600">{{ $training['files_summary'] }}</td>

                                <td class="no-print px-3 py-3 align-middle">
                                    {{-- Same button size at every screen width (no xl: switches), so zooming
                                         never changes their size or makes them wrap. pr-3 nudges them left. --}}
                                    <div class="flex flex-nowrap items-center justify-end gap-1.5 pr-3">
                                        <button
                                            type="button"
                                            data-view-training
                                            aria-label="View training details"
                                            title="View training details"
                                            class="inline-flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg bg-[#4318FF] px-2.5 py-2
                                                   text-[11px] font-bold leading-none text-white shadow-sm transition hover:bg-[#3510D6]
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                        >
                                            <i data-lucide="eye" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                            <span>View more</span>
                                        </button>

                                        <button
                                            type="button"
                                            data-edit-training
                                            class="inline-flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg bg-[#3B82F6] px-2.5 py-2
                                                   text-[11px] font-bold leading-none text-white shadow-sm transition hover:bg-[#2563EB]
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]/40"
                                        >
                                            <i data-lucide="pencil" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                            <span>Edit</span>
                                        </button>

                                        <button
                                            type="button"
                                            data-delete-training
                                            class="inline-flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg bg-[#EF4444] px-2.5 py-2
                                                   text-[11px] font-bold leading-none text-white shadow-sm transition hover:bg-[#DC2626]
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                                        >
                                            <i data-lucide="trash-2" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        <tr id="trainingEmptyRow" class="hidden training-empty-row">
                            <td colspan="8" class="px-4 py-10 text-center">
                                <div class="flex flex-col items-center gap-1.5 text-slate-500">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100">
                                        <i data-lucide="search-x" class="h-5 w-5" aria-hidden="true"></i>
                                    </span>
                                    <p class="text-[12px] font-semibold text-[#1B2559]">No trainings match your filters.</p>
                                    <p class="text-[10px]">Try a different role, category, nature, or record type.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Assigned Trainings panel -->
        <section
            id="panel-assigned-trainings"
            role="tabpanel"
            aria-labelledby="tab-assigned-trainings"
            data-tab-panel="assigned-trainings"
            class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
        >
            <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                Assigned Trainings
            </h2>
            <p class="mt-1 text-xs leading-snug text-slate-500">
                Training items assigned to you by the Director, and certificate submission.
            </p>

            <section class="mt-5">
                <h3 class="mb-2 text-[14px] font-bold text-[#1B2559]">Pending Assigned Trainings</h3>
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full min-w-[1000px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th scope="col" class="h-8 w-[17%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                <th scope="col" class="h-8 w-[13%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                <th scope="col" class="h-8 w-[13%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Start Date</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">End Date</th>
                                <th scope="col" class="h-8 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Description</th>
                                <th scope="col" class="no-print h-8 w-[10%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeAssignedToMe ?? [] as $assigned)
                                <tr class="border-t border-slate-100 align-top">
                                    <td class="px-3 py-3 text-[11px] font-bold text-[#1B2559]">
                                        <div>{{ $assigned['title'] }}</div>
                                        <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[9px] font-bold
                                            @if ($assigned['status_key'] === 'overdue') bg-red-100 text-red-700
                                            @elseif ($assigned['status_key'] === 'awaiting_certificate') bg-indigo-100 text-indigo-700
                                            @else bg-amber-100 text-amber-800 @endif">
                                            {{ $assigned['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['venue'] }}</td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['category'] }}</td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['role'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">{{ $assigned['start_date'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">{{ $assigned['end_date'] }}</td>
                                    <td class="px-3 py-3 text-[11px] leading-snug text-slate-600">{{ $assigned['description'] }}</td>
                                    <td class="no-print px-3 py-3">
                                        <div class="flex flex-col gap-1.5">
                                            @if ($assigned['can_mark_done'])
                                                <form method="POST" action="{{ route('office-head.assignments.mark-done', ['assignee' => $assigned['id']]) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full rounded-md bg-[#4318FF] px-2 py-1.5 text-[10px] font-bold text-white hover:bg-[#3510D6]">Mark as done</button>
                                                </form>
                                            @endif
                                            @if ($assigned['can_upload'])
                                                <form method="POST" action="{{ route('office-head.assignments.certificate', ['assignee' => $assigned['id']]) }}" enctype="multipart/form-data" class="space-y-1">
                                                    @csrf
                                                    <input type="file" name="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" required class="w-full text-[9px] text-[#1B2559]">
                                                    <button type="submit" class="w-full rounded-md bg-[#10B981] px-2 py-1.5 text-[10px] font-bold text-white hover:bg-[#059669]">Upload certificate</button>
                                                </form>
                                            @endif
                                            @if ($assigned['can_cancel'])
                                                <form method="POST" action="{{ route('office-head.assignments.cancel', ['assignee' => $assigned['id']]) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full rounded-md bg-slate-100 px-2 py-1.5 text-[10px] font-bold text-slate-700 hover:bg-slate-200">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                        No pending assignments yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="mt-5">
                <h3 class="mb-2 text-[14px] font-bold text-[#1B2559]">Completed Assigned Trainings</h3>
                <div class="overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full min-w-[1000px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th scope="col" class="h-8 w-[17%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                <th scope="col" class="h-8 w-[13%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                <th scope="col" class="h-8 w-[13%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Start Date</th>
                                <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">End Date</th>
                                <th scope="col" class="h-8 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Description</th>
                                <th scope="col" class="no-print h-8 w-[10%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($completedAssignedToMe ?? [] as $assigned)
                                <tr class="border-t border-slate-100 align-top">
                                    <td class="px-3 py-3 text-[11px] font-bold text-[#1B2559]">{{ $assigned['title'] }}</td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['venue'] }}</td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['category'] }}</td>
                                    <td class="px-3 py-3 text-[11px] text-slate-600">{{ $assigned['role'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">{{ $assigned['start_date'] }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">{{ $assigned['end_date'] }}</td>
                                    <td class="px-3 py-3 text-[11px] leading-snug text-slate-600">{{ $assigned['description'] }}</td>
                                    <td class="no-print px-3 py-3">
                                        @if (! empty($assigned['certificate']))
                                            <a href="{{ $assigned['certificate']['url'] }}" target="_blank" rel="noopener" class="inline-flex rounded-md bg-emerald-50 px-2 py-1.5 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100">View certificate</a>
                                        @else
                                            <span class="text-[10px] font-semibold text-slate-400">Completed</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-[13px] text-slate-500">
                                        No completed assignments yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </section>

        <!-- Assigned to my staff panel -->
        <section
            id="panel-assigned-to-staff"
            role="tabpanel"
            aria-labelledby="tab-assigned-to-staff"
            data-tab-panel="assigned-to-staff"
            class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
        >
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Assigned to my staff
                    </h2>
                    <p class="mt-1 text-xs leading-snug text-slate-500">
                        Assignments you created for your office staff, with each person's current status.
                    </p>
                </div>

                <button
                    type="button"
                    data-modal-open="assignTrainingModal"
                    class="no-print inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                >
                    <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i>
                    Assign Training
                </button>
            </div>

            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-8 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Staff</th>
                            <th scope="col" class="h-8 w-[25%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training</th>
                            <th scope="col" class="h-8 w-[12%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                            <th scope="col" class="h-8 w-[16%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                            <th scope="col" class="h-8 w-[12%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Status</th>
                        </tr>
                    </thead>
                    <tbody id="staffAssignmentsBody">
                        @forelse ($assignedByMe ?? [] as $row)
                            <tr class="border-t border-slate-100">
                                <td class="px-3 py-3 text-[11px] font-bold text-[#1B2559]">{{ $row['staff_name'] }}</td>
                                <td class="px-3 py-3 text-[11px] text-slate-600">{{ $row['title'] }}</td>
                                <td class="px-3 py-3 text-[11px] text-slate-600">{{ $row['role'] }}</td>
                                <td class="px-3 py-3 text-[11px] text-slate-500">{{ $row['start_date'] }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold
                                        @if ($row['status_key'] === 'completed') bg-emerald-100 text-emerald-700
                                        @elseif ($row['status_key'] === 'overdue') bg-red-100 text-red-700
                                        @elseif ($row['status_key'] === 'cancelled') bg-slate-100 text-slate-600
                                        @else bg-amber-100 text-amber-800 @endif">
                                        {{ $row['status_label'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr id="staffAssignmentsEmpty">
                                <td colspan="5" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                    No assignments to your staff yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Uploaded Files panel -->
        <section
            id="panel-uploaded-files"
            role="tabpanel"
            aria-labelledby="tab-uploaded-files"
            data-tab-panel="uploaded-files"
            class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
        >
            <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                Uploaded Files
            </h2>
            <p class="mt-1 text-xs leading-snug text-slate-500">
                Certificate of completion files per training/event.
            </p>

            @if (! empty($uploadedFiles))
                <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                    <table class="w-full min-w-[600px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">File</th>
                                <th class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Source</th>
                                <th class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Uploaded</th>
                                <th class="px-3 py-2 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($uploadedFiles as $file)
                                <tr class="border-t border-slate-100">
                                    <td class="px-3 py-2.5 text-[11px] font-semibold text-[#1B2559]">{{ $file['name'] }}</td>
                                    <td class="px-3 py-2.5 text-[11px] text-slate-600">{{ $file['source'] }}</td>
                                    <td class="px-3 py-2.5 text-[11px] text-slate-500">{{ $file['uploaded_at'] }}</td>
                                    <td class="px-3 py-2.5">
                                        <a href="{{ $file['url'] }}" target="_blank" rel="noopener" class="rounded-md bg-[#EEF2FF] px-2 py-1 text-[10px] font-bold text-[#1A237E]">Open</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-4 flex min-h-20 flex-col items-center justify-center text-center">
                    <h3 class="text-[14px] font-bold text-[#1B2559]">
                        No uploaded certificates yet
                    </h3>
                    <p class="mt-1 text-[13px] leading-snug text-slate-500">
                        Upload your certificate of completion from the Assigned Trainings tab.
                    </p>
                </div>
            @endif
        </section>
    </main>

    <!-- Add Training modal -->
    <div
        id="addTrainingModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="add-training-modal-panel max-h-[90vh] w-full max-w-2xl scale-95 overflow-y-auto rounded-2xl bg-white p-6 shadow-xl transition-transform duration-200"
        >
            <div class="mb-5 flex items-center justify-between">
                <h2 id="modalTitle" class="text-xl font-bold text-[#1B2559]">Add New Training</h2>
                <button
                    type="button"
                    data-modal-close
                    aria-label="Close"
                    class="rounded-lg p-1.5 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"
                >
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form id="trainingForm" class="space-y-4">
                @csrf

                <div class="flex flex-col">
                    <label for="trainingName" class="mb-1.5 text-sm font-bold text-[#1B2559]">Training/Event Name <span class="required-marker" aria-hidden="true">*</span></label>
                    <input
                        type="text" id="trainingName" name="trainingName" required
                        placeholder="e.g., Leadership for Multi-Center Teams"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                </div>

                <div class="flex flex-col">
                    <label for="trainingVenue" class="mb-1.5 text-sm font-bold text-[#1B2559]">Venue <span class="required-marker" aria-hidden="true">*</span></label>
                    <input
                        type="text" id="trainingVenue" name="trainingVenue" required
                        placeholder="e.g., ADZU Main Campus"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="flex flex-col">
                        <label for="trainingStartDate" class="mb-1.5 text-sm font-bold text-[#1B2559]">Start Date <span class="required-marker" aria-hidden="true">*</span></label>
                        <input
                            type="date" id="trainingStartDate" name="trainingStartDate" required
                            class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                    </div>
                    <div class="flex flex-col">
                        <label for="trainingEndDate" class="mb-1.5 text-sm font-bold text-[#1B2559]">End Date <span class="required-marker" aria-hidden="true">*</span></label>
                        <input
                            type="date" id="trainingEndDate" name="trainingEndDate" required
                            class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="flex flex-col">
                        <label for="trainingNature" class="mb-1.5 text-sm font-bold text-[#1B2559]">Nature <span class="required-marker" aria-hidden="true">*</span></label>
                        <select
                            id="trainingNature" name="trainingNature" required
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                            <option value="">Select nature</option>
                            <option value="Internal">Internal</option>
                            <option value="External">External</option>
                        </select>
                    </div>
                    <div class="flex flex-col">
                        <label for="trainingScope" class="mb-1.5 text-sm font-bold text-[#1B2559]">Scope <span class="required-marker" aria-hidden="true">*</span></label>
                        <select
                            id="trainingScope" name="trainingScope" required
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                            <option value="">Select scope</option>
                            <option value="Local">Local</option>
                            <option value="Regional">Regional</option>
                            <option value="National">National</option>
                            <option value="International">International</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label for="trainingCategory" class="mb-1.5 text-sm font-bold text-[#1B2559]">Category <span class="required-marker" aria-hidden="true">*</span></label>
                    <select
                        id="trainingCategory" name="trainingCategory" required
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                        <option value="">Select category</option>
                        @foreach ($trainingCategories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col">
                    <label for="trainingRecordType" class="mb-1.5 text-sm font-bold text-[#1B2559]">Record type <span class="required-marker" aria-hidden="true">*</span></label>
                    <select
                        id="trainingRecordType" name="trainingRecordType" required
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                        <option value="Attended">Attended</option>
                        <option value="Conducted">Conducted</option>
                    </select>
                </div>

                <fieldset class="flex flex-col">
                    <legend class="mb-1.5 text-sm font-bold text-[#1B2559]">Competencies (optional)</legend>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-2">
                        @foreach ($trainingCompetencies as $competency)
                            <label class="flex cursor-pointer items-center gap-2 rounded-md px-1 py-1 text-[11px] font-semibold text-[#1B2559] hover:bg-slate-50">
                                <input type="checkbox" name="competencies[]" value="{{ $competency }}" class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#4318FF]">
                                {{ $competency }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="flex flex-col">
                    <legend class="mb-1.5 text-sm font-bold text-[#1B2559]">Knowledge (optional)</legend>
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-2">
                        @foreach ($trainingKnowledgeAreas as $knowledgeArea)
                            <label class="flex cursor-pointer items-center gap-2 rounded-md px-1 py-1 text-[11px] font-semibold text-[#1B2559] hover:bg-slate-50">
                                <input type="checkbox" name="knowledge[]" value="{{ $knowledgeArea }}" class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#4318FF]">
                                {{ $knowledgeArea }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="flex flex-col">
                    <legend class="mb-1.5 text-sm font-bold text-[#1B2559]">Roles (Select all that apply) <span class="required-marker" aria-hidden="true">*</span></legend>
                    <div class="mt-1 grid grid-cols-[repeat(auto-fit,minmax(140px,1fr))] gap-2.5">
                        @foreach ($trainingRoles as $role)
                            <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold text-[#1B2559]">
                                <input
                                    type="checkbox" name="roles[]" value="{{ $role }}"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#4318FF]"
                                >
                                {{ $role }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="flex flex-col">
                    <label for="trainingDescription" class="mb-1.5 text-sm font-bold text-[#1B2559]">Description (Optional)</label>
                    <textarea
                        id="trainingDescription" name="trainingDescription" rows="3"
                        placeholder="Additional details about the training..."
                        class="min-h-20 resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button
                        type="button" data-modal-close
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#707EAE] px-4
                               text-[11px] font-semibold text-white shadow-sm transition-colors hover:bg-[#5f6c99]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#707EAE]"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                               text-[11px] font-semibold text-white shadow-sm transition-colors hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40 focus-visible:ring-offset-2"
                    >
                        <i data-lucide="save" class="h-4 w-4" aria-hidden="true"></i>
                        Save Training
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Training details modal (populated from the selected row) -->
    <div
        id="trainingDetailsModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="trainingDetailsTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="max-h-[90vh] w-full max-w-4xl scale-95 overflow-y-auto rounded-2xl border-[3px] border-[#1A237E]
                   bg-white shadow-2xl transition-transform duration-200"
        >
            <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="graduation-cap" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="trainingDetailsTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Training Details
                        </h2>
                        <p class="mt-0.5 text-[12px] leading-snug text-slate-500">
                            Complete information about this training record.
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    data-modal-close
                    aria-label="Close training details"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-50 text-[#1B2559]
                           transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2
                           focus-visible:ring-[#4318FF]/40"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </header>

            <div class="space-y-4 p-5 sm:p-6">
                <section class="flex items-center justify-between gap-4 rounded-xl bg-gradient-to-r from-[#EEF2FF] to-[#E3DEFF] px-4 py-4 sm:px-5">
                    <div class="min-w-0">
                        <h3 id="detailTitle" class="text-[17px] font-bold leading-tight text-[#1B2559]"></h3>
                        <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                            <i data-lucide="circle-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            <span id="detailStatus"></span>
                        </span>
                    </div>
                    <span class="hidden h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/70 text-[#4318FF] sm:flex">
                        <i data-lucide="award" class="h-8 w-8" aria-hidden="true"></i>
                    </span>
                </section>

                <div class="grid gap-3 sm:grid-cols-2">
                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                            <i data-lucide="clipboard-list" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                            Training Information
                        </h3>
                        <dl class="mt-3 space-y-2 text-[11px] text-[#1B2559]">
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Venue:</dt>
                                <dd id="detailVenue"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Category:</dt>
                                <dd id="detailCategory"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Nature:</dt>
                                <dd id="detailNature"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Scope:</dt>
                                <dd id="detailScope"></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                            <i data-lucide="calendar-days" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                            Schedule
                        </h3>
                        <dl class="mt-3 space-y-2 text-[11px] text-[#1B2559]">
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Start Date:</dt>
                                <dd id="detailStart"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">End Date:</dt>
                                <dd id="detailEnd"></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                            <i data-lucide="users-round" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                            Participation Details
                        </h3>
                        <dl class="mt-3 space-y-2 text-[11px] text-[#1B2559]">
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Record Type:</dt>
                                <dd id="detailType"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Role:</dt>
                                <dd id="detailRole"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Status:</dt>
                                <dd id="detailStatusText" class="font-semibold text-emerald-700"></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                            <i data-lucide="info" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                            Additional Information
                        </h3>
                        <dl class="mt-3 space-y-2 text-[11px] text-[#1B2559]">
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Description:</dt>
                                <dd id="detailDescription"></dd>
                            </div>
                            <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                <dt class="text-slate-500">Record Created:</dt>
                                <dd id="detailCreated"></dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                    <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                        <i data-lucide="file-text" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                        Certificate Files
                        <span id="detailFileCount" class="rounded-full bg-[#EAE7FF] px-2 py-0.5 text-[10px] font-bold text-[#4318FF]"></span>
                    </h3>
                    <div id="detailCertificateFiles" class="mt-3 divide-y divide-slate-200 overflow-hidden rounded-lg border border-slate-200 bg-white"></div>

                    <form id="trainingCertificateForm" class="mt-3 flex flex-wrap items-center gap-2" enctype="multipart/form-data">
                        <input type="file" id="trainingCertificateFile" name="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" class="text-[11px] text-[#1B2559]" required>
                        <button type="submit" class="rounded-lg bg-[#10B981] px-3 py-2 text-[11px] font-bold text-white hover:bg-[#059669]">Upload certificate</button>
                    </form>
                </section>
            </div>
        </div>
    </div>

    <!-- Delete training modal -->
    <div
        id="deleteTrainingModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="deleteTrainingTitle"
        aria-describedby="deleteTrainingDescription"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="w-full max-w-sm scale-95 rounded-2xl border-[4px] border-[#1A237E] bg-white p-6 text-center
                   shadow-xl transition-transform duration-200"
        >
            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-red-50 text-[#EF4444]">
                <i data-lucide="triangle-alert" class="h-6 w-6" aria-hidden="true"></i>
            </span>
            <h2 id="deleteTrainingTitle" class="mt-3 text-[18px] font-bold text-[#1B2559]">
                Delete Training?
            </h2>
            <p id="deleteTrainingDescription" class="mt-1 text-[13px] text-slate-500">
                This action cannot be undone.
            </p>
            <div class="mt-5 flex justify-center gap-2">
                <button
                    type="button"
                    id="confirmDeleteTrainingButton"
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#EF4444] px-4 text-[11px]
                           font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
                >
                    <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                    Delete
                </button>
                <button
                    type="button"
                    data-modal-close
                    class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#707EAE] px-4 text-[11px]
                           font-bold text-white shadow-sm transition hover:bg-[#5f6c99]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#707EAE]/40"
                >
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Assign Training modal -->
    <div
        id="assignTrainingModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="assignTrainingTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="w-full max-w-[560px] scale-95 rounded-2xl border-[4px] border-[#1A237E] bg-white p-6 shadow-xl transition-transform duration-200"
        >
            <div class="mb-5 flex items-center justify-between gap-4">
                <h2 id="assignTrainingTitle" class="text-xl font-bold text-[#1B2559]">
                    Assign Training to {{ $officeCode }} Staff
                </h2>
                <button
                    type="button"
                    data-modal-close
                    aria-label="Close"
                    class="rounded-lg p-1.5 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"
                >
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <form id="assignTrainingForm" class="space-y-4">
                @csrf

                <div class="flex flex-col">
                    <label for="assignTrainingTitleInput" class="mb-1.5 text-sm font-bold text-[#1B2559]">
                        Training title <span class="required-marker" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text" id="assignTrainingTitleInput" name="trainingTitle" required
                        placeholder="e.g., Leadership for Multi-Center Teams"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                </div>

                <div class="flex flex-col">
                    <label for="assignDescription" class="mb-1.5 text-sm font-bold text-[#1B2559]">Description / Objectives <span class="required-marker">*</span></label>
                    <textarea id="assignDescription" name="description" rows="2" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10" placeholder="Describe the goals and expected outcomes..."></textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="flex flex-col">
                        <label for="assignDeadline" class="mb-1.5 text-sm font-bold text-[#1B2559]">Deadline <span class="required-marker">*</span></label>
                        <input type="date" id="assignDeadline" name="deadline" required class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10">
                    </div>
                    <div class="flex flex-col">
                        <label for="assignCategory" class="mb-1.5 text-sm font-bold text-[#1B2559]">Category <span class="required-marker">*</span></label>
                        <select id="assignCategory" name="category" required class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10">
                            <option value="">Select category</option>
                            @foreach ($trainingCategories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col">
                        <label for="assignNature" class="mb-1.5 text-sm font-bold text-[#1B2559]">Nature</label>
                        <select id="assignNature" name="nature" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10">
                            <option value="Internal">Internal</option>
                            <option value="External">External</option>
                        </select>
                    </div>
                    <div class="flex flex-col">
                        <label for="assignScope" class="mb-1.5 text-sm font-bold text-[#1B2559]">Scope</label>
                        <select id="assignScope" name="scope" class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10">
                            <option value="Local">Local</option>
                            <option value="Regional">Regional</option>
                            <option value="National">National</option>
                            <option value="International">International</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label for="assignVenue" class="mb-1.5 text-sm font-bold text-[#1B2559]">Venue <span class="required-marker">*</span></label>
                    <input type="text" id="assignVenue" name="venue" required placeholder="Training location or room..." class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10">
                </div>

                <div class="flex flex-col">
                    <label for="assignRole" class="mb-1.5 text-sm font-bold text-[#1B2559]">Role</label>
                    <select
                        id="assignRole" name="role"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                        @foreach ($assignmentRoles as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                        @endforeach
                    </select>
                </div>

                <fieldset class="flex flex-col">
                    <legend class="mb-1.5 text-sm font-bold text-[#1B2559]">
                        Staff members <span class="required-marker" aria-hidden="true">*</span>
                    </legend>
                    <div class="mt-1 grid grid-cols-1 gap-2 sm:grid-cols-2">
                        @foreach ($staffMembers as $member)
                            <label class="flex cursor-pointer items-center gap-2 text-sm font-semibold text-[#1B2559]">
                                <input
                                    type="checkbox" name="staff[]" value="{{ $member['id'] }}" data-staff-name="{{ $member['name'] }}"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#10B981]"
                                >
                                {{ $member['name'] }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button" data-modal-close
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#EF4444] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                        Create assignment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Frontend-only feedback toast -->
    <div
        id="trainingToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[360px]"
    >
        <div class="flex items-start gap-2.5 rounded-xl border border-[#10B981]/40 bg-white px-4 py-3 shadow-lg">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECFDF5] text-[#10B981]">
                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p id="trainingToastText" class="text-[12px] font-semibold leading-snug text-[#1B2559]"></p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            /* ------------------------------------------------------------
               Section tabs: mouse, keyboard, and ARIA state.
            ------------------------------------------------------------ */
            const tabs = [...document.querySelectorAll('[data-tab]')];
            const panels = [...document.querySelectorAll('[data-tab-panel]')];
            const csrfToken = @json(csrf_token());
            const trainingBaseUrl = @json(url('office-head/trainings'));
            const assignmentsBaseUrl = @json(url('office-head/assignments'));
            let detailTrainingId = null;

            const setActiveTab = (tab) => {
                tabs.forEach((item) => {
                    const active = item === tab;
                    item.setAttribute('aria-selected', String(active));
                    item.tabIndex = active ? 0 : -1;
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.tabPanel !== tab.dataset.tab);
                });
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => setActiveTab(tab));

                tab.addEventListener('keydown', (event) => {
                    let next = null;

                    if (event.key === 'ArrowRight') {
                        next = tabs[(index + 1) % tabs.length];
                    } else if (event.key === 'ArrowLeft') {
                        next = tabs[(index - 1 + tabs.length) % tabs.length];
                    } else if (event.key === 'Home') {
                        next = tabs[0];
                    } else if (event.key === 'End') {
                        next = tabs[tabs.length - 1];
                    }

                    if (next) {
                        event.preventDefault();
                        setActiveTab(next);
                        next.focus();
                    }
                });
            });

            /* Deep links from Directories: open the requested tab and preselect a staff member. */
            const query = new URLSearchParams(window.location.search);
            const requestedTab = tabs.find((tab) => tab.dataset.tab === query.get('tab'));

            if (requestedTab) {
                setActiveTab(requestedTab);
                requestedTab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            }

            const requestedStaff = query.get('staff');

            if (requestedStaff) {
                document.querySelectorAll('input[name="staff[]"]').forEach((input) => {
                    if (input.dataset.staffName === requestedStaff || input.value === requestedStaff) input.checked = true;
                });
                if (requestedStaff || query.get('assign') === '1') {
                    window.setTimeout(() => {
                        const assignModal = document.getElementById('assignTrainingModal');
                        if (assignModal) openModal('assignTrainingModal', null);
                    }, 0);
                }
            }

            /* ------------------------------------------------------------
               Filters and live count.
            ------------------------------------------------------------ */
            const filterRole = document.getElementById('filterRole');
            const filterCategory = document.getElementById('filterCategory');
            const filterNature = document.getElementById('filterNature');
            const filterRecordType = document.getElementById('filterRecordType');
            const countLabel = document.getElementById('trainingCount');
            const emptyRow = document.getElementById('trainingEmptyRow');
            const tableBody = document.getElementById('trainingsBody');
            const getRows = () => [...(tableBody?.querySelectorAll('[data-training-row]') ?? [])];

            const applyFilters = () => {
                const role = filterRole?.value ?? '';
                const category = filterCategory?.value ?? '';
                const nature = filterNature?.value ?? '';
                const type = filterRecordType?.value ?? '';
                let visible = 0;

                getRows().forEach((row) => {
                    const show = (!role || row.dataset.role === role)
                        && (!category || row.dataset.category === category)
                        && (!nature || row.dataset.nature === nature)
                        && (!type || row.dataset.type === type);

                    row.classList.toggle('hidden', !show);

                    if (show) {
                        visible += 1;
                    }
                });

                if (countLabel) {
                    countLabel.textContent = String(visible);
                }

                emptyRow?.classList.toggle('hidden', visible !== 0);
            };

            [filterRole, filterCategory, filterNature, filterRecordType].forEach((select) => {
                select?.addEventListener('change', applyFilters);
            });

            applyFilters();

            /* ------------------------------------------------------------
               Modals (reusable): data-modal-open="id", data-modal,
               data-modal-panel, data-modal-close.
            ------------------------------------------------------------ */
            let lastOpener = null;
            let pendingDeleteRow = null;

            const openModal = (id, opener) => {
                const modal = document.getElementById(id);

                if (!modal) {
                    return;
                }

                lastOpener = opener || null;
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('[data-modal-panel]')?.classList.replace('scale-95', 'scale-100');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');

                const focusTarget = modal.querySelector('input:not([type="hidden"]), select, textarea')
                    || modal.querySelector('[data-modal-close]');
                focusTarget?.focus();
            };

            const closeModal = (modal) => {
                if (!modal) {
                    return;
                }

                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('[data-modal-panel]')?.classList.replace('scale-100', 'scale-95');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                lastOpener?.focus();
            };

            document.querySelectorAll('[data-modal-open]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.modalOpen, button));
            });

            document.querySelectorAll('[data-modal]').forEach((modal) => {
                modal.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', () => closeModal(modal));
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal(modal);
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }

                document.querySelectorAll('[data-modal][aria-hidden="false"]').forEach(closeModal);
            });

            /* ------------------------------------------------------------
               Toast feedback (frontend only).
            ------------------------------------------------------------ */
            const toast = document.getElementById('trainingToast');
            const toastText = document.getElementById('trainingToastText');
            let toastTimer = null;

            const showToast = (message) => {
                if (!toast || !toastText) {
                    return;
                }

                toastText.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3600);
            };

            /* ------------------------------------------------------------
               Helpers.
            ------------------------------------------------------------ */
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const setText = (id, value) => {
                const element = document.getElementById(id);
                if (element) element.textContent = value;
            };

            /* ------------------------------------------------------------
               Training details: populate from the clicked row.
            ------------------------------------------------------------ */
            document.querySelectorAll('[data-view-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    const row = button.closest('[data-training-row]');

                    if (!row) {
                        return;
                    }

                    setText('detailTitle', row.dataset.title);
                    setText('detailStatus', row.dataset.status);
                    setText('detailVenue', row.dataset.venue);
                    setText('detailCategory', row.dataset.category);
                    setText('detailNature', row.dataset.nature);
                    setText('detailScope', row.dataset.scope);
                    setText('detailStart', row.dataset.start);
                    setText('detailEnd', row.dataset.end);
                    setText('detailType', row.dataset.type);
                    setText('detailRole', row.dataset.role);
                    setText('detailStatusText', row.dataset.status);
                    setText('detailDescription', row.dataset.description);
                    setText('detailCreated', row.dataset.created);

                    detailTrainingId = row.dataset.id;

                    let files = [];
                    try { files = JSON.parse(row.dataset.filesItems || '[]'); } catch (e) { files = []; }

                    setText('detailFileCount', `${files.length} ${files.length === 1 ? 'file' : 'files'}`);

                    const certificateFiles = document.getElementById('detailCertificateFiles');

                    if (certificateFiles) {
                        certificateFiles.innerHTML = files.length
                            ? files.map((file) => `
                                <div class="flex min-w-0 items-center gap-3 px-3 py-2">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-white" style="background-color: #3B82F6">
                                        <i data-lucide="file-text" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="break-all text-[11px] font-semibold leading-snug text-[#1B2559]">${escapeHtml(file.name)}</p>
                                        <p class="text-[10px] text-slate-500">${escapeHtml(file.type || 'File')}</p>
                                    </div>
                                    <a href="${escapeHtml(file.url || '#')}" target="_blank" rel="noopener" aria-label="Open ${escapeHtml(file.name)}"
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-[#1B2559] transition hover:bg-[#EEF2FF]">
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                    </a>
                                </div>
                            `).join('')
                            : '<div class="px-3 py-3 text-[11px] text-slate-500">No certificates uploaded yet.</div>';

                        if (window.lucide) {
                            window.lucide.createIcons();
                        }
                    }

                    openModal('trainingDetailsModal', button);
                });
            });

            /* ------------------------------------------------------------
               Delete flow.
            ------------------------------------------------------------ */
            document.querySelectorAll('[data-delete-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    pendingDeleteRow = button.closest('[data-training-row]');
                    openModal('deleteTrainingModal', button);
                });
            });

            document.getElementById('confirmDeleteTrainingButton')?.addEventListener('click', async () => {
                if (!pendingDeleteRow) return;

                try {
                    const response = await fetch(`${trainingBaseUrl}/${pendingDeleteRow.dataset.id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to delete training record.');
                        return;
                    }

                    pendingDeleteRow.remove();
                    pendingDeleteRow = null;
                    closeModal(document.getElementById('deleteTrainingModal'));
                    applyFilters();
                    showToast(data.message || 'Training record deleted.');
                } catch (error) {
                    showToast('Unable to delete training record.');
                }
            });

            document.getElementById('trainingCertificateForm')?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const fileInput = document.getElementById('trainingCertificateFile');
                if (!detailTrainingId || !fileInput?.files?.length) return;

                const formData = new FormData();
                formData.append('file', fileInput.files[0]);

                try {
                    const response = await fetch(`${trainingBaseUrl}/${detailTrainingId}/certificate`, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to upload certificate.');
                        return;
                    }
                    showToast(data.message || 'Certificate uploaded successfully.');
                    window.setTimeout(() => window.location.reload(), 400);
                } catch (error) {
                    showToast('Unable to upload certificate.');
                }
            });

            /* ------------------------------------------------------------
               Edit training: prefill the add form and update the row in place.
            ------------------------------------------------------------ */
            const trainingForm = document.getElementById('trainingForm');
            const modalTitle = document.getElementById('modalTitle');
            let editingRow = null;

            const toInputDate = (value) => {
                if (!value) return '';

                const parsed = new Date(value);

                if (Number.isNaN(parsed.getTime())) return '';

                const year = parsed.getFullYear();
                const month = String(parsed.getMonth() + 1).padStart(2, '0');
                const day = String(parsed.getDate()).padStart(2, '0');

                return `${year}-${month}-${day}`;
            };

            const formatDisplayDate = (value) => {
                if (!value) return '';

                const parsed = new Date(`${value}T00:00:00`);

                return Number.isNaN(parsed.getTime())
                    ? value
                    : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            };

            const setFormValue = (id, value) => {
                const field = document.getElementById(id);

                if (field) field.value = value ?? '';
            };

            const resetTrainingForm = () => {
                editingRow = null;
                trainingForm?.reset();
                if (modalTitle) modalTitle.textContent = 'Add New Training';
            };

            document.querySelectorAll('[data-edit-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    const row = button.closest('[data-training-row]');

                    if (!row || !trainingForm) return;

                    editingRow = row;

                    setFormValue('trainingName', row.dataset.title);
                    setFormValue('trainingVenue', row.dataset.venue);
                    setFormValue('trainingStartDate', toInputDate(row.dataset.start));
                    setFormValue('trainingEndDate', toInputDate(row.dataset.end));
                    setFormValue('trainingNature', row.dataset.nature);
                    setFormValue('trainingScope', row.dataset.scope);
                    setFormValue('trainingCategory', row.dataset.category);
                    setFormValue('trainingRecordType', row.dataset.type);
                    setFormValue('trainingDescription', row.dataset.description);

                    const roles = String(row.dataset.role || '')
                        .split(',')
                        .map((role) => role.trim())
                        .filter(Boolean);

                    trainingForm.querySelectorAll('input[name="roles[]"]').forEach((input) => {
                        input.checked = roles.includes(input.value);
                    });

                    if (modalTitle) modalTitle.textContent = 'Edit Training';

                    openModal('addTrainingModal', button);
                });
            });

            document.querySelectorAll('[data-modal-open="addTrainingModal"]').forEach((button) => {
                button.addEventListener('click', resetTrainingForm);
            });

            /* ------------------------------------------------------------
               Add / edit submit (frontend only).
            ------------------------------------------------------------ */
            trainingForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                const formData = new FormData(trainingForm);
                const editingId = editingRow?.dataset.id;
                const url = editingId ? `${trainingBaseUrl}/${editingId}` : trainingBaseUrl;
                if (editingId) formData.append('_method', 'PUT');

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const firstError = Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to save training record.';
                        showToast(firstError);
                        return;
                    }

                    const wasEditing = Boolean(editingId);
                    resetTrainingForm();
                    closeModal(document.getElementById('addTrainingModal'));
                    showToast(data.message || (wasEditing ? 'Training record updated.' : 'Training saved to your records.'));
                    window.setTimeout(() => window.location.reload(), 400);
                } catch (error) {
                    showToast('Unable to save training record.');
                }
            });

            /* ------------------------------------------------------------
               Assigned to my staff: create assignments (frontend only).
            ------------------------------------------------------------ */
            const initialsOf = (name) => {
                const parts = String(name).trim().split(/\s+/).filter(Boolean);
                const first = parts[0]?.[0] ?? '';
                const last = parts.length > 1 ? parts[parts.length - 1][0] : '';

                return (first + last).toUpperCase();
            };

            const formatAssignmentDate = (value) => {
                if (!value) return '';

                const parsed = new Date(`${value}T00:00:00`);

                return Number.isNaN(parsed.getTime())
                    ? value
                    : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            };

            const formatAssignmentRange = (start, end) => {
                const from = formatAssignmentDate(start);
                const to = formatAssignmentDate(end);

                if (from && to && from !== to) return `${from} – ${to}`;

                return from || to || '—';
            };

            const assignmentForm = document.getElementById('assignTrainingForm');
            const assignmentsBody = document.getElementById('staffAssignmentsBody');
            const assignmentsEmpty = document.getElementById('staffAssignmentsEmpty');

            assignmentForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                const title = document.getElementById('assignTrainingTitleInput')?.value.trim() ?? '';
                const description = document.getElementById('assignDescription')?.value.trim() ?? '';
                const category = document.getElementById('assignCategory')?.value ?? '';
                const deadline = document.getElementById('assignDeadline')?.value ?? '';
                const nature = document.getElementById('assignNature')?.value ?? 'Internal';
                const scope = document.getElementById('assignScope')?.value ?? 'Local';
                const venue = document.getElementById('assignVenue')?.value.trim() ?? '';
                const role = document.getElementById('assignRole')?.value ?? 'Participant';
                const selected = [...assignmentForm.querySelectorAll('input[name="staff[]"]:checked')]
                    .map((checkbox) => checkbox.value);

                if (!title) return;

                if (selected.length === 0) {
                    showToast('Select at least one staff member.');
                    return;
                }

                const formData = new FormData();
                formData.append('title', title);
                formData.append('description', description);
                formData.append('category', category);
                formData.append('deadline', deadline);
                formData.append('nature', nature);
                formData.append('scope', scope);
                formData.append('venue', venue);
                selected.forEach((userId, index) => {
                    formData.append(`staff[${index}][user_id]`, userId);
                    formData.append(`staff[${index}][role]`, role);
                });

                try {
                    const response = await fetch(@json(route('office-head.assignments.store')), {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to create assignment.');
                        return;
                    }

                    assignmentForm.reset();
                    closeModal(document.getElementById('assignTrainingModal'));
                    showToast(data.message || `Training assigned to ${selected.length} staff.`);
                    window.setTimeout(() => window.location.reload(), 400);
                } catch (error) {
                    showToast('Unable to create assignment.');
                }
            });

            /* ------------------------------------------------------------
               Export the visible table as an Excel-compatible file.
            ------------------------------------------------------------ */
            document.getElementById('exportButton')?.addEventListener('click', () => {
                const table = document.getElementById('trainingsTable');

                if (!table) {
                    return;
                }

                const headers = [...table.querySelectorAll('thead th')]
                    .filter((cell) => !cell.classList.contains('no-print'))
                    .map((cell) => cell.innerText.trim());

                const bodyRows = getRows()
                    .filter((row) => !row.classList.contains('hidden'))
                    .map((row) => [...row.querySelectorAll('td')]
                        .filter((cell) => !cell.classList.contains('no-print'))
                        .map((cell) => cell.innerText.trim()));

                const escapeCell = (value) => String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');

                const html = `
                    <html xmlns:x="urn:schemas-microsoft-com:office:excel">
                    <head><meta charset="utf-8"></head>
                    <body>
                        <table border="1">
                            <thead><tr>${headers.map((header) => `<th>${escapeCell(header)}</th>`).join('')}</tr></thead>
                            <tbody>${bodyRows.map((cells) => `<tr>${cells.map((cell) => `<td>${escapeCell(cell)}</td>`).join('')}</tr>`).join('')}</tbody>
                        </table>
                    </body>
                    </html>`;

                const blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'my-trainings.xls';
                link.click();

                URL.revokeObjectURL(url);
                showToast('Excel export downloaded.');
            });

            document.getElementById('printButton')?.addEventListener('click', () => window.print());
        });
    </script>
@endpush