@extends('layouts.staff')

@section('title', 'My Trainings | SDU-STMS')

@push('styles')
    @vite('resources/css/staff/my-trainings.css')
@endpush

@section('content')
    @php
        if (false) {
        $trainings = [[
            'title' => 'Volunteer Coordination Fundamentals',
            'date' => 'Aug 3, 2026 - Aug 12, 2026',
            'start_date' => 'Aug 3, 2026',
            'end_date' => 'Aug 12, 2026',
            'role' => 'Participant',
            'type' => 'Attended',
            'category' => 'Peace Education & Advocacy',
            'venue' => 'Community Learning Center',
            'nature' => 'Internal',
            'scope' => 'Local',
            'status' => 'Completed',
            'description' => 'Preview record for the My Trainings interface.',
            'record_created' => 'Aug 19, 2026',
            'files_summary' => '3 files (1 Document, 2 Images)',
            'files' => [
                [
                    'name' => 'Volunteer_Coordination_Fundamentals_Proof_1_ProgramFlow.docx',
                    'type' => 'Word Document',
                    'icon' => 'file-text',
                    'color' => '#3B82F6',
                ],
                [
                    'name' => 'Volunteer_Coordination_Fundamentals_Proof_2_EventPhoto1.png',
                    'type' => 'Image',
                    'icon' => 'image',
                    'color' => '#C026D3',
                ],
                [
                    'name' => 'Volunteer_Coordination_Fundamentals_Proof_3_EventPhoto2.png',
                    'type' => 'Image',
                    'icon' => 'image',
                    'color' => '#059669',
                ],
            ],
        ]];
        $trainingPreview = $trainings[0] ?? null;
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
        }
    @endphp

    <!-- Header -->
    <header class="no-print z-20 bg-[#F4F7FE] pb-3 lg:sticky lg:top-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">

            <div class="flex min-w-0 flex-1 items-start gap-3 pr-14 sm:pr-0">
                <button
                    type="button"
                    id="sidebarToggle"
                    class="rounded-lg p-2 text-[#1B2559] transition-colors hover:bg-white lg:hidden"
                    aria-label="Toggle navigation"
                >
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        My Trainings
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Track and manage trainings you've attended, facilitated, organized, or presented.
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
                id="tab-uploaded-files"
                aria-controls="panel-uploaded-files"
                aria-selected="false"
                tabindex="-1"
                data-tab="uploaded-files"
                class="tab-button inline-flex h-7 items-center rounded-lg border px-3 text-[11px] font-bold
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
            >
                Uploaded Files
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
                        Joined trainings/events for {{ auth()->user()?->name ?? 'Staff Member' }} from staff data and your added records.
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

            <!-- Filters (ids are prefixed with "filter" so they don't clash with the modal form ids) -->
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
                    <span id="trainingCount">{{ count($trainings) }}</span>
                    <span id="trainingCountLabel">{{ count($trainings) === 1 ? 'training' : 'trainings' }}</span>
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

                    <tbody>
                        @forelse ($trainings as $training)
                            <tr
                                data-training-preview-row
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
                        @empty
                            <tr data-empty-row class="training-empty-row">
                                <td colspan="8" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                    No trainings found.
                                </td>
                            </tr>
                        @endforelse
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
            class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm"
        >
            <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                Assigned Trainings
            </h2>
            <p class="mt-1 text-xs leading-snug text-slate-500">
                Assigned training items and certificate submission.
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
                                                <form method="POST" action="{{ route('staff.assignments.mark-done', ['assignee' => $assigned['id']]) }}">
                                                    @csrf
                                                    <button type="submit" class="w-full rounded-md bg-[#4318FF] px-2 py-1.5 text-[10px] font-bold text-white hover:bg-[#3510D6]">Mark as done</button>
                                                </form>
                                            @endif
                                            @if ($assigned['can_upload'])
                                                <form method="POST" action="{{ route('staff.assignments.certificate', ['assignee' => $assigned['id']]) }}" enctype="multipart/form-data" class="space-y-1">
                                                    @csrf
                                                    <input type="file" name="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" required class="w-full text-[9px] text-[#1B2559]">
                                                    <button type="submit" class="w-full rounded-md bg-[#10B981] px-2 py-1.5 text-[10px] font-bold text-white hover:bg-[#059669]">Upload certificate</button>
                                                </form>
                                            @endif
                                            @if ($assigned['can_cancel'])
                                                <form method="POST" action="{{ route('staff.assignments.cancel', ['assignee' => $assigned['id']]) }}">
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

        <!-- Uploaded Files panel -->
        <section
            id="panel-uploaded-files"
            role="tabpanel"
            aria-labelledby="tab-uploaded-files"
            data-tab-panel="uploaded-files"
            class="print-card mt-4 hidden rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm"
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
            <!-- Header -->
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

                <!-- Name -->
                <div class="flex flex-col">
                    <label for="trainingName" class="mb-1.5 text-sm font-bold text-[#1B2559]">Training/Event Name <span class="required-marker" aria-hidden="true">*</span></label>
                    <input
                        type="text" id="trainingName" name="trainingName" required
                        placeholder="e.g., Leadership for Multi-Center Teams"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                </div>

                <!-- Venue -->
                <div class="flex flex-col">
                    <label for="trainingVenue" class="mb-1.5 text-sm font-bold text-[#1B2559]">Venue <span class="required-marker" aria-hidden="true">*</span></label>
                    <input
                        type="text" id="trainingVenue" name="trainingVenue" required
                        placeholder="e.g., ADZU Main Campus"
                        class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                </div>

                <!-- Dates -->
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

                <!-- Nature + Scope -->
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

                <!-- Category (options to be filled in later) -->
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

                <!-- Record type -->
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

                <!-- Roles -->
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

                <!-- Description -->
                <div class="flex flex-col">
                    <label for="trainingDescription" class="mb-1.5 text-sm font-bold text-[#1B2559]">Description (Optional)</label>
                    <textarea
                        id="trainingDescription" name="trainingDescription" rows="3"
                        placeholder="Additional details about the training..."
                        class="min-h-20 resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    ></textarea>
                </div>

                <!-- Actions -->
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

    @if (false)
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
                            <h3 class="text-[17px] font-bold leading-tight text-[#1B2559]">
                                {{ $trainingPreview['title'] }}
                            </h3>
                            <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                                <i data-lucide="circle-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                {{ $trainingPreview['status'] }}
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
                                    <dd>{{ $trainingPreview['venue'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Category:</dt>
                                    <dd>{{ $trainingPreview['category'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Nature:</dt>
                                    <dd>{{ $trainingPreview['nature'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Scope:</dt>
                                    <dd>{{ $trainingPreview['scope'] }}</dd>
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
                                    <dd>{{ $trainingPreview['start_date'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">End Date:</dt>
                                    <dd>{{ $trainingPreview['end_date'] }}</dd>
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
                                    <dd>{{ $trainingPreview['type'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Role:</dt>
                                    <dd>{{ $trainingPreview['role'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Status:</dt>
                                    <dd class="font-semibold text-emerald-700">{{ $trainingPreview['status'] }}</dd>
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
                                    <dd>{{ $trainingPreview['description'] }}</dd>
                                </div>
                                <div class="grid grid-cols-[6.5rem_1fr] gap-2">
                                    <dt class="text-slate-500">Record Created:</dt>
                                    <dd>{{ $trainingPreview['record_created'] }}</dd>
                                </div>
                            </dl>
                        </section>
                    </div>

                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                            <i data-lucide="file-text" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                            Certificate Files
                            <span class="rounded-full bg-[#EAE7FF] px-2 py-0.5 text-[10px] font-bold text-[#4318FF]">
                                {{ count($trainingPreview['files']) }} files
                            </span>
                        </h3>
                        <div class="mt-3 divide-y divide-slate-200 overflow-hidden rounded-lg border border-slate-200 bg-white">
                            @foreach ($trainingPreview['files'] as $file)
                                <div class="flex min-w-0 items-center gap-3 px-3 py-2">
                                    <span
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-white"
                                        style="background-color: {{ $file['color'] }}"
                                    >
                                        <i data-lucide="{{ $file['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="break-all text-[11px] font-semibold leading-snug text-[#1B2559]">{{ $file['name'] }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $file['type'] }}</p>
                                    </div>
                                    <button
                                        type="button"
                                        aria-label="Download {{ $file['name'] }}"
                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200
                                               text-[#1B2559] transition hover:bg-[#EEF2FF] focus:outline-none
                                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                                    >
                                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

            </div>
        </div>
    @endif

    <div id="staffTrainingDetailsModal" data-modal role="dialog" aria-modal="true" aria-hidden="true" class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200">
        <div data-modal-panel class="max-h-[90vh] w-full max-w-2xl scale-95 overflow-y-auto rounded-2xl border-[4px] border-[#1A237E] bg-white p-6 shadow-xl transition-transform duration-200">
            <div class="flex items-center justify-between gap-3">
                <h2 id="staffDetailTitle" class="text-[18px] font-bold text-[#1B2559]">Training details</h2>
                <button type="button" data-modal-close class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100" aria-label="Close details"><i data-lucide="x" class="h-5 w-5"></i></button>
            </div>
            <div id="staffDetailBody" class="mt-4 space-y-3 text-[12px] text-[#1B2559]"></div>
            <form id="staffTrainingCertificateForm" class="mt-4 flex flex-wrap items-center gap-2" enctype="multipart/form-data">
                <input type="file" id="staffTrainingCertificateFile" name="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" required class="text-[11px] text-[#1B2559]">
                <button type="submit" class="rounded-lg bg-[#10B981] px-3 py-2 text-[11px] font-bold text-white hover:bg-[#059669]">Upload certificate</button>
            </form>
        </div>
    </div>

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
            const trainingBaseUrl = @json(url('staff/trainings'));
            let detailTrainingId = null;
            let pendingDeleteRow = null;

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

            /* ------------------------------------------------------------
               Modals (reusable): data-modal-open="id", data-modal,
               data-modal-panel, data-modal-close.
            ------------------------------------------------------------ */
            let lastOpener = null;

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

                // Click on the dark backdrop closes the modal.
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

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[character]));

            document.querySelectorAll('[data-view-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    const row = button.closest('[data-training-preview-row]');
                    if (!row) return;

                    detailTrainingId = row.dataset.id;
                    const body = document.getElementById('staffDetailBody');
                    const title = document.getElementById('staffDetailTitle');
                    if (title) title.textContent = row.dataset.title || 'Training details';

                    let files = [];
                    try { files = JSON.parse(row.dataset.filesItems || '[]'); } catch (e) { files = []; }

                    const info = [
                        ['Venue', row.dataset.venue],
                        ['Category', row.dataset.category],
                        ['Nature', row.dataset.nature],
                        ['Scope', row.dataset.scope],
                        ['Start Date', row.dataset.start],
                        ['End Date', row.dataset.end],
                        ['Record Type', row.dataset.type],
                        ['Role', row.dataset.role],
                        ['Description', row.dataset.description],
                        ['Record Created', row.dataset.created],
                    ];

                    if (body) {
                        body.innerHTML = `<dl class="grid gap-2 sm:grid-cols-2">
                            ${info.map(([label, value]) => `<div class="rounded-lg border border-slate-200 bg-[#FAFAFF] px-3 py-2"><dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">${escapeHtml(label)}</dt><dd class="mt-0.5 text-[11px] font-semibold">${escapeHtml(value || '—')}</dd></div>`).join('')}
                        </dl>
                        <div class="rounded-lg border border-slate-200 bg-white p-3">
                            <p class="text-[11px] font-bold text-[#1B2559]">Certificates (${files.length})</p>
                            ${files.length ? `<ul class="mt-1.5 space-y-1">${files.map((file) => `<li><a class="text-[11px] font-semibold text-[#4318FF] underline" href="${escapeHtml(file.url || '#')}" target="_blank" rel="noopener">${escapeHtml(file.name)}</a></li>`).join('')}</ul>` : '<p class="mt-1 text-[11px] text-slate-500">No certificate uploaded yet.</p>'}
                        </div>`;
                    }

                    openModal('staffTrainingDetailsModal', button);
                });
            });

            document.querySelectorAll('[data-delete-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    pendingDeleteRow = button.closest('[data-training-preview-row]');
                    openModal('deleteTrainingModal', button);
                });
            });

            document.getElementById('staffTrainingCertificateForm')?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const fileInput = document.getElementById('staffTrainingCertificateFile');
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
                    const row = button.closest('[data-training-preview-row]');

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
                const editingId = editingRow?.dataset.id ?? (editingRow ? editingRow.dataset.id : null);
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

                    const wasEditing = Boolean(editingRow);
                    resetTrainingForm();
                    closeModal(document.getElementById('addTrainingModal'));
                    showToast(data.message || (wasEditing ? 'Training record updated.' : 'Training saved to your records.'));
                    window.setTimeout(() => window.location.reload(), 400);
                } catch (error) {
                    showToast('Unable to save training record.');
                }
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
                    const tableBody = document.querySelector('#trainingsTable tbody');
                    const remainingRows = tableBody?.querySelectorAll('[data-training-preview-row]').length ?? 0;
                    const trainingCount = document.getElementById('trainingCount');
                    const trainingCountLabel = document.getElementById('trainingCountLabel');
                    if (trainingCount) trainingCount.textContent = String(remainingRows);
                    if (trainingCountLabel) trainingCountLabel.textContent = remainingRows === 1 ? 'training' : 'trainings';
                    showToast(data.message || 'Training record deleted.');
                } catch (error) {
                    showToast('Unable to delete training record.');
                }
            });

            /* ------------------------------------------------------------
               Export the visible table as Excel with the SDU/ADZU letterhead.
            ------------------------------------------------------------ */
            document.getElementById('exportButton')?.addEventListener('click', async () => {
                const table = document.getElementById('trainingsTable');

                if (!table) {
                    return;
                }

                const headers = ['Training / Event', 'Date', 'Role', 'Type', 'Category', 'Venue', 'Certificate Files'];
                const rows = [...table.querySelectorAll('tr[data-training-preview-row]')]
                    .filter((row) => !row.classList.contains('hidden'))
                    .map((row) => [...row.querySelectorAll('td')]
                        .slice(0, 7)
                        .map((cell) => cell.innerText.trim().replace(/\s+/g, ' ')));

                await window.StmsExport.downloadExcel(
                    'my-trainings',
                    'My Trainings Report',
                    headers,
                    rows,
                    window.StmsExport.generatedMeta(@json(auth()->user()?->name ?? 'Staff Member'))
                );
            });

            // Print the active panel with the SDU/ADZU letterhead.
            document.getElementById('printButton')?.addEventListener('click', async () => {
                const panel = document.querySelector('[data-tab-panel]:not(.hidden)');
                await window.StmsExport.printContent(
                    'My Trainings Report',
                    panel,
                    window.StmsExport.generatedMeta(@json(auth()->user()?->name ?? 'Staff Member'))
                );
            });
        });
    </script>
@endpush