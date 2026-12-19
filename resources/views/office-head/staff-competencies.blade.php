@extends('layouts.office-head')

@php
    if (false) {
    $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
    $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

    $staffCompetencies = [
        [
            'name' => $displayName,
            'role' => 'Office Head',
            'skills' => ['Leadership', 'Public Speaking', 'Facilitation', 'Project Management'],
            'knowledge' => ['Community Development', 'Policy Analysis', 'Participatory Learning'],
            'training_history' => [
                ['title' => 'Livelihood Program Design Workshop', 'date' => 'Jun 3, 2026', 'role' => 'Documenter', 'category' => 'Peace Education & Advocacy'],
                ['title' => 'Leadership for Multi-Center Teams', 'date' => 'Jul 10, 2024', 'role' => 'Organizer', 'category' => 'Cultural Heritage & Arts'],
                ['title' => 'Digital Records and Analytics Training', 'date' => 'Aug 17, 2025', 'role' => 'Documenter', 'category' => 'Leadership & Governance'],
                ['title' => 'Volunteer Coordination Fundamentals', 'date' => 'Sep 24, 2026', 'role' => 'Organizer', 'category' => 'Other'],
                ['title' => 'Stakeholder Engagement Simulation', 'date' => 'Oct 4, 2024', 'role' => 'Documenter', 'category' => 'Project Management'],
                ['title' => 'Program Evaluation in Practice', 'date' => 'Nov 11, 2025', 'role' => 'Organizer', 'category' => 'Environmental Stewardship'],
            ],
        ],
        [
            'name' => 'Elena Mae R. Castro',
            'role' => 'Staff',
            'skills' => ['Community Organizing', 'Facilitation', 'Stakeholder Engagement', 'Peace Education'],
            'knowledge' => ['Conflict Resolution', 'Human Rights Advocacy', 'Community Needs Assessment'],
            'training_history' => [
                ['title' => 'Office Records Management Basics', 'date' => 'Feb 26, 2026', 'role' => 'Organizer', 'category' => 'Leadership & Governance'],
                ['title' => 'Leadership for Multi-Center Teams', 'date' => 'Jul 10, 2024', 'role' => 'Participant', 'category' => 'Cultural Heritage & Arts'],
                ['title' => 'Stakeholder Engagement Simulation', 'date' => 'Oct 4, 2024', 'role' => 'Participant', 'category' => 'Project Management'],
                ['title' => 'Volunteer Coordination Fundamentals', 'date' => 'Sep 24, 2026', 'role' => 'Organizer', 'category' => 'Other'],
                ['title' => 'Program Evaluation in Practice', 'date' => 'Nov 11, 2025', 'role' => 'Participant', 'category' => 'Environmental Stewardship'],
            ],
        ],
        [
            'name' => 'Gabriel H. Luna',
            'role' => 'Staff',
            'skills' => ['Data Literacy', 'Project Management', 'Monitoring & Evaluation'],
            'knowledge' => ['Data Privacy', 'Statistical Analysis', 'Research Methods'],
            'training_history' => [
                ['title' => 'Data Privacy Orientation', 'date' => 'Feb 05, 2026', 'role' => 'Facilitator', 'category' => 'Leadership & Governance'],
                ['title' => 'Cybersecurity Awareness Session', 'date' => 'Mar 11, 2026', 'role' => 'Facilitator', 'category' => 'Environmental Stewardship'],
                ['title' => 'Digital Records and Analytics Training', 'date' => 'Aug 17, 2025', 'role' => 'Participant', 'category' => 'Leadership & Governance'],
                ['title' => 'Program Evaluation in Practice', 'date' => 'Nov 11, 2025', 'role' => 'Documenter', 'category' => 'Environmental Stewardship'],
            ],
        ],
    ];

    $allCompetencies = collect($staffCompetencies)
        ->pluck('skills')
        ->flatten()
        ->unique()
        ->sort()
        ->values()
        ->all();

    $staffCount = count($staffCompetencies);

    $staffProfiles = collect($staffCompetencies)
        ->map(static fn (array $staff): array => [
            'name' => $staff['name'],
            'role' => $staff['role'],
            'knowledge' => $staff['knowledge'],
            'training_history' => $staff['training_history'],
        ])
        ->all();

    $initials = static function (string $name): string {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? '';
        $last = count($parts) > 1 ? $parts[count($parts) - 1] : '';

        return strtoupper(substr($first, 0, 1).substr($last, 0, 1));
    };
    }
    $initials = $initials ?? static function (string $name): string {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = $parts[0] ?? '';
        $last = count($parts) > 1 ? $parts[count($parts) - 1] : '';
        return strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
    };
@endphp

@section('title', 'Staff Competencies | SDU-STMS')

@push('styles')
    @vite('resources/css/office-head/staff-competencies.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Staff Competencies
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Competencies for {{ $officeCode }} staff only — click a name to view details, or filter and assign skills.
                    </p>
                </div>
            </div>

        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <section aria-labelledby="competencies-heading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#EEF2FF] text-[#1A237E]">
                            <i data-lucide="users" class="h-5 w-5" aria-hidden="true"></i>
                        </span>

                        <div class="min-w-0">
                            <h2 id="competencies-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                                Office competencies directory
                            </h2>
                            <p class="mt-1 text-[12px] leading-snug text-[#1B2559]">
                                Optional filter by competency within your office.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-[#F8FAFC] px-3 py-1 text-[10px] font-bold text-[#1B2559]">
                            <i data-lucide="users" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            {{ $staffCount }} staff
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-[#F8FAFC] px-3 py-1 text-[10px] font-bold text-[#1B2559]">
                            <i data-lucide="badge-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            {{ count($allCompetencies) }} competencies
                        </span>
                    </div>
                </div>

                <div class="mt-5 rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                    <div class="grid gap-3 lg:grid-cols-2">
                        <div>
                            <label for="competencySearch" class="text-[11px] font-bold text-[#1B2559]">
                                Search staff or competency
                            </label>

                            <div class="relative mt-1.5">
                                <i
                                    data-lucide="search"
                                    class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                    aria-hidden="true"
                                ></i>
                                <input
                                    type="search"
                                    id="competencySearch"
                                    placeholder="Search by name or skill..."
                                    class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-[12px]
                                           text-[#1B2559] shadow-sm transition placeholder:text-slate-400
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="competencyFilter" class="text-[11px] font-bold text-[#1B2559]">
                                Filter by competency
                            </label>

                            <div class="relative mt-1.5">
                                <select
                                    id="competencyFilter"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white
                                           pl-3 pr-9 text-[12px] font-semibold text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="">— All {{ $officeCode }} staff —</option>
                                    @foreach ($allCompetencies as $competency)
                                        <option value="{{ $competency }}">{{ $competency }}</option>
                                    @endforeach
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"
                                    aria-hidden="true"
                                ></i>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 flex justify-end">
                        <button
                            type="button"
                            id="competencyClearFilters"
                            class="hidden items-center gap-1.5 rounded-md px-2 py-1 text-[10px]
                                   font-bold text-[#1A237E] transition hover:bg-white focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
                        >
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Clear filters
                        </button>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <p
                            id="competencyCount"
                            role="status"
                            aria-live="polite"
                            class="text-[11px] font-semibold text-[#1B2559]"
                        >
                            {{ $staffCount }} {{ $officeCode }} staff shown.
                        </p>

                        <label
                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-md border border-slate-200
                                   bg-white px-2.5 py-1 text-[10px] font-bold text-[#1B2559] transition
                                   hover:bg-[#F8FAFF]"
                        >
                            <input
                                type="checkbox"
                                id="selectAllStaff"
                                class="h-3.5 w-3.5 rounded border-slate-300 text-[#1A237E]
                                       focus:ring-2 focus:ring-[#1A237E]/40"
                            >
                            Select all
                        </label>
                    </div>

                    <button
                        type="button"
                        id="assignSelectedButton"
                        disabled
                        class="ml-auto inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40
                               disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500
                               disabled:shadow-none disabled:hover:bg-slate-300"
                    >
                        <i data-lucide="users" class="h-4 w-4" aria-hidden="true"></i>
                        <span id="assignSelectedLabel">Assign selected</span>
                    </button>
                </div>

                <div class="mt-3 overflow-hidden rounded-lg border border-slate-200">
                    <div data-competency-header class="hidden bg-[#F4F7FE] px-4 py-2.5 xl:grid xl:grid-cols-[minmax(0,30%)_minmax(0,1fr)_110px] xl:items-center xl:gap-4">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Skills</span>
                        <span class="text-right text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</span>
                    </div>

                    <div class="divide-y divide-slate-200">
                        @foreach ($staffCompetencies as $staffIndex => $staff)
                            <div
                                data-competency-row
                                data-staff-index="{{ $staffIndex }}"
                                data-name="{{ $staff['name'] }}"
                                data-role="{{ $staff['role'] }}"
                                data-skills="{{ json_encode($staff['skills']) }}"
                                class="grid gap-2.5 px-4 py-3.5 transition hover:bg-[#F8FAFF]
                                       xl:grid-cols-[minmax(0,30%)_minmax(0,1fr)_110px] xl:items-center xl:gap-4"
                            >
                                <div class="flex min-w-0 items-center gap-2.5">
                                    <input
                                        type="checkbox"
                                        data-staff-select
                                        value="{{ $staffIndex }}"
                                        aria-label="Select {{ $staff['name'] }}"
                                        class="h-4 w-4 shrink-0 rounded border-slate-300 text-[#1A237E]
                                               focus:ring-2 focus:ring-[#1A237E]/40"
                                    >
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1A237E] text-[10px] font-bold text-white">
                                        {{ $initials($staff['name']) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <button
                                            type="button"
                                            data-staff-profile="{{ $staffIndex }}"
                                            class="group flex max-w-full items-center gap-1 rounded text-left
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                                            aria-haspopup="dialog"
                                            title="View {{ $staff['name'] }}'s profile"
                                        >
                                            <span class="truncate text-[12px] font-bold text-[#1B2559] transition
                                                         group-hover:text-[#1A237E] group-hover:underline">
                                                {{ $staff['name'] }}
                                            </span>
                                            <i
                                                data-lucide="eye"
                                                class="h-3 w-3 shrink-0 text-slate-400 transition group-hover:text-[#1A237E]"
                                                aria-hidden="true"
                                            ></i>
                                        </button>
                                        <p class="text-[10px] text-slate-500">
                                            {{ $staff['role'] }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    data-skills-cell
                                    class="flex flex-wrap gap-1.5 xl:col-start-2 xl:row-start-1"
                                >
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($staff['skills'] as $skill)
                                            <span class="inline-flex items-center rounded-full bg-[#10B981] px-2.5 py-0.5
                                                         text-[10px] font-bold text-white shadow-sm ring-1 ring-inset ring-white/20">
                                                {{ $skill }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    data-assign-staff="{{ $staffIndex }}"
                                    class="inline-flex h-8 items-center justify-center justify-self-end gap-1.5 rounded-md
                                           bg-[#10B981] px-3 text-[11px] font-bold text-white shadow-sm transition
                                           hover:bg-[#059669] focus:outline-none focus-visible:ring-2
                                           focus-visible:ring-[#10B981]/40 xl:col-start-3 xl:row-start-1"
                                >
                                    <i data-lucide="user-plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Assign
                                </button>
                            </div>
                        @endforeach

                        <div id="competencyEmptyRow" class="hidden px-4 py-10 text-center">
                            <div class="flex flex-col items-center gap-2 text-slate-500">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100">
                                    <i data-lucide="search-x" class="h-5 w-5" aria-hidden="true"></i>
                                </span>
                                <p class="text-[12px] font-semibold text-[#1B2559]">No staff match your filters.</p>
                                <p class="text-[10px]">Try a different name or competency.</p>
                                <button
                                    type="button"
                                    id="competencyEmptyClear"
                                    class="mt-1 inline-flex items-center gap-1.5 rounded-md border border-slate-200
                                           bg-white px-2.5 py-1 text-[10px] font-bold text-[#1A237E] transition
                                           hover:bg-[#F8FAFF] focus:outline-none focus-visible:ring-2
                                           focus-visible:ring-[#1A237E]/30"
                                >
                                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Clear filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </section>
    </main>

    <script type="application/json" id="competencyOptionsData">{!! json_encode($allCompetencies, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <script type="application/json" id="staffProfileData">{!! json_encode($staffProfiles, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <!-- Staff profile modal -->
    <div
        id="staffProfileModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="sp-center">
            <div
                class="sp-panel"
                role="dialog"
                aria-modal="true"
                aria-labelledby="staff-profile-title"
                tabindex="-1"
            >
                <div class="sp-body">
                    <div class="sp-head">
                        <div class="sp-id">
                            <span id="profileAvatar" class="sp-avatar" aria-hidden="true"></span>
                            <div style="min-width:0">
                                <h2 id="staff-profile-title" class="sp-name"></h2>
                                <div class="sp-chips">
                                    <span id="profileRole" class="sp-chip sp-chip--role"></span>
                                    <span class="sp-chip">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg>
                                        <span id="profileOffice"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <button type="button" data-profile-close class="sp-close" aria-label="Close staff profile">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <dl class="sp-stats" style="margin-bottom:0">
                        <div class="sp-stat sp-stat--skills">
                            <dd id="profileStatCompetencies" class="sp-stat-num" style="margin:0"></dd>
                            <dt class="sp-stat-label">Competencies</dt>
                        </div>
                        <div class="sp-stat sp-stat--knowledge">
                            <dd id="profileStatKnowledge" class="sp-stat-num" style="margin:0"></dd>
                            <dt class="sp-stat-label">Knowledge areas</dt>
                        </div>
                        <div class="sp-stat">
                            <dd id="profileStatTrainings" class="sp-stat-num" style="margin:0"></dd>
                            <dt class="sp-stat-label">Trainings</dt>
                        </div>
                    </dl>

                    <section class="sp-group sp-group--skills" aria-labelledby="profile-competencies-label">
                        <h3 id="profile-competencies-label" class="sp-group-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg>
                            Competencies
                        </h3>
                        <p class="sp-group-hint">What they can do — applied skills.</p>
                        <div id="profileCompetencies" class="sp-pills"></div>
                    </section>

                    <section class="sp-group sp-group--knowledge" aria-labelledby="profile-knowledge-label">
                        <h3 id="profile-knowledge-label" class="sp-group-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 7v14M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/></svg>
                            Knowledge
                        </h3>
                        <p class="sp-group-hint">What they know — subject-matter areas.</p>
                        <div id="profileKnowledge" class="sp-pills"></div>
                    </section>

                    <div class="sp-section-head">
                        <h3 id="profile-training-label" class="sp-section-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/></svg>
                            Training history
                        </h3>
                        <span id="profileTrainingCount" class="sp-section-meta"></span>
                    </div>

                    <div class="sp-table-wrap">
                        <div class="sp-scroll competency-scroll">
                            <table class="sp-table" aria-labelledby="profile-training-label">
                                <thead>
                                    <tr>
                                        <th scope="col">Training / Event</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Category</th>
                                    </tr>
                                </thead>
                                <tbody id="profileTrainingBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Frontend-only feedback toast -->
    <div
        id="competencyToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[360px]"
    >
        <div class="flex items-start gap-2.5 rounded-xl border border-[#10B981]/40 bg-white px-4 py-3 shadow-lg">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECFDF5] text-[#10B981]">
                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p id="competencyToastText" class="text-[12px] font-semibold leading-snug text-[#1B2559]"></p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows = [...document.querySelectorAll('[data-competency-row]')];
            const totalStaff = rows.length;
            const searchInput = document.getElementById('competencySearch');
            const filterSelect = document.getElementById('competencyFilter');
            const clearButton = document.getElementById('competencyClearFilters');
            const countLabel = document.getElementById('competencyCount');
            const selectAll = document.getElementById('selectAllStaff');
            const assignSelectedButton = document.getElementById('assignSelectedButton');
            const assignSelectedLabel = document.getElementById('assignSelectedLabel');
            const emptyRow = document.getElementById('competencyEmptyRow');
            const emptyClearButton = document.getElementById('competencyEmptyClear');
            const optionsDataElement = document.getElementById('competencyOptionsData');
            const competencyOptions = optionsDataElement ? JSON.parse(optionsDataElement.textContent) : [];
            const profilesDataElement = document.getElementById('staffProfileData');
            const staffProfiles = profilesDataElement ? JSON.parse(profilesDataElement.textContent) : [];
            const officeCode = @json($officeCode);

            const modal = document.getElementById('assignCompetencyModal');
            const modalPanel = modal?.querySelector('[role="dialog"]');
            const modalTitle = document.getElementById('assign-competency-title');
            const modalSubtitle = document.getElementById('assignCompetencySubtitle');
            const currentSkillsWrap = document.getElementById('assignCurrentSkills');
            const optionsWrap = document.getElementById('assignSkillOptions');
            const selectedSkillsCount = document.getElementById('assignSelectedSkillsCount');
            const saveButton = document.getElementById('assignSaveButton');
            const toast = document.getElementById('competencyToast');
            const toastText = document.getElementById('competencyToastText');

            const profileModal = document.getElementById('staffProfileModal');
            const profilePanel = profileModal?.querySelector('[role="dialog"]');

            let activeRows = [];
            let activeTrigger = null;
            let profileTrigger = null;
            let toastTimer = null;

            const refreshIcons = () => window.lucide?.createIcons?.();

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const badge = (skill) => `
                <span class="inline-flex items-center rounded-full bg-[#10B981] px-2.5 py-0.5
                             text-[10px] font-bold text-white shadow-sm ring-1 ring-inset ring-white/20">
                    ${escapeHtml(skill)}
                </span>`;

            const checkIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';

            /* Competency = solid teal pill with a check. */
            const competencyPill = (skill) => `<span class="sp-pill sp-pill--skill">${checkIcon}${escapeHtml(skill)}</span>`;

            /* Knowledge = outlined, squarer pill with no icon. */
            const knowledgePill = (topic) => `<span class="sp-pill sp-pill--knowledge">${escapeHtml(topic)}</span>`;

            const emptyNote = (text) => `<p class="sp-empty">${escapeHtml(text)}</p>`;

            const roleBadge = (role) => `<span class="sp-role sp-role--${escapeHtml(String(role).toLowerCase())}">${escapeHtml(role)}</span>`;

            const initialsOf = (name) => {
                const parts = String(name).trim().split(/\s+/).filter(Boolean);
                const first = parts[0]?.[0] ?? '';
                const last = parts.length > 1 ? parts[parts.length - 1][0] : '';

                return (first + last).toUpperCase();
            };

            const formatDate = (value) => {
                const parsed = new Date(value);

                return Number.isNaN(parsed.getTime())
                    ? value
                    : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            };

            const getSkills = (row) => {
                try {
                    return JSON.parse(row.dataset.skills) || [];
                } catch {
                    return [];
                }
            };

            const setSkills = (row, skills) => {
                row.dataset.skills = JSON.stringify(skills);
                const cell = row.querySelector('[data-skills-cell]');

                if (cell) {
                    cell.innerHTML = `<div class="flex flex-wrap gap-1.5">${skills.map(badge).join('')}</div>`;
                }
            };

            const visibleRows = () => rows.filter((row) => !row.classList.contains('hidden'));

            const syncSelection = () => {
                const visible = visibleRows();
                const checkedVisible = visible.filter((row) => row.querySelector('[data-staff-select]')?.checked);
                const checkedAll = rows.filter((row) => row.querySelector('[data-staff-select]')?.checked);

                if (assignSelectedButton) {
                    assignSelectedButton.disabled = checkedAll.length === 0;
                }

                if (assignSelectedLabel) {
                    assignSelectedLabel.textContent = checkedAll.length > 0
                        ? `Assign selected (${checkedAll.length})`
                        : 'Assign selected';
                }

                if (selectAll) {
                    selectAll.checked = visible.length > 0 && checkedVisible.length === visible.length;
                    selectAll.indeterminate = checkedVisible.length > 0 && checkedVisible.length < visible.length;
                    selectAll.disabled = visible.length === 0;
                }

                rows.forEach((row) => {
                    const checked = row.querySelector('[data-staff-select]')?.checked;
                    row.classList.toggle('bg-[#EEF2FF]', Boolean(checked));
                });
            };

            const applyFilters = () => {
                const query = searchInput?.value.trim().toLowerCase() ?? '';
                const competency = filterSelect?.value ?? '';
                let visible = 0;

                rows.forEach((row) => {
                    const skills = getSkills(row);
                    const matchesQuery = !query
                        || row.dataset.name.toLowerCase().includes(query)
                        || skills.some((skill) => skill.toLowerCase().includes(query));
                    const matchesCompetency = !competency || skills.includes(competency);
                    const show = matchesQuery && matchesCompetency;

                    row.classList.toggle('hidden', !show);

                    if (show) {
                        visible += 1;
                    } else {
                        const checkbox = row.querySelector('[data-staff-select]');
                        if (checkbox) checkbox.checked = false;
                    }
                });

                if (countLabel) {
                    countLabel.textContent = visible === totalStaff
                        ? `${totalStaff} ${officeCode} staff shown.`
                        : `${visible} of ${totalStaff} ${officeCode} staff shown.`;
                }

                emptyRow?.classList.toggle('hidden', visible !== 0);
                clearButton?.classList.toggle('hidden', !query && !competency);
                syncSelection();
            };

            const showToast = (message) => {
                if (!toast || !toastText) return;

                toastText.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3600);
            };

            const lockScroll = () => {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

                document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                document.body.classList.add('scroll-locked');
            };

            const unlockScroll = () => {
                document.body.classList.remove('scroll-locked');
            };

            /* Shared Tab focus trap for both dialogs. */
            const trapTab = (event, container, panel) => {
                if (event.key !== 'Tab') return;

                const focusable = [...container.querySelectorAll(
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
            };

            /* ---------- Staff profile modal ---------- */
            const closeProfileModal = ({ restoreFocus = true } = {}) => {
                if (!profileModal || profileModal.classList.contains('hidden')) return;

                profileModal.classList.add('hidden');
                profileModal.setAttribute('aria-hidden', 'true');
                unlockScroll();

                if (restoreFocus && profileTrigger && document.contains(profileTrigger)) {
                    profileTrigger.focus({ preventScroll: true });
                }
            };

            const openProfileModal = (row, trigger) => {
                if (!profileModal || !row) return;

                const index = Number(row.dataset.staffIndex);
                const profile = staffProfiles[index];

                if (!profile) return;

                profileTrigger = trigger || document.activeElement;

                /* Competencies come from the row so newly assigned ones show up here too. */
                const competencies = getSkills(row);
                const knowledge = profile.knowledge ?? [];
                const history = [...(profile.training_history ?? [])]
                    .sort((a, b) => new Date(b.date) - new Date(a.date));

                const setText = (id, value) => {
                    const element = document.getElementById(id);
                    if (element) element.textContent = value;
                };

                setText('profileAvatar', initialsOf(profile.name));
                setText('staff-profile-title', profile.name);
                setText('profileRole', profile.role);
                setText('profileOffice', officeCode);
                setText('profileStatCompetencies', competencies.length);
                setText('profileStatKnowledge', knowledge.length);
                setText('profileStatTrainings', history.length);
                setText('profileTrainingCount', history.length ? `${history.length} · newest first` : '');

                document.getElementById('profileCompetencies').innerHTML = competencies.length
                    ? competencies.map(competencyPill).join('')
                    : emptyNote('No competencies assigned yet.');

                document.getElementById('profileKnowledge').innerHTML = knowledge.length
                    ? knowledge.map(knowledgePill).join('')
                    : emptyNote('No knowledge areas recorded.');

                document.getElementById('profileTrainingBody').innerHTML = history.length
                    ? history.map((item) => `
                        <tr>
                            <td class="sp-title">${escapeHtml(item.title)}</td>
                            <td class="sp-nowrap">${escapeHtml(formatDate(item.date))}</td>
                            <td>${roleBadge(item.role)}</td>
                            <td class="sp-cat">${escapeHtml(item.category)}</td>
                        </tr>`).join('')
                    : '<tr><td colspan="4" class="sp-table-empty">No training history yet.</td></tr>';

                refreshIcons();
                lockScroll();
                profileModal.classList.remove('hidden');
                profileModal.setAttribute('aria-hidden', 'false');
                profilePanel?.focus({ preventScroll: true });
            };

            document.querySelectorAll('[data-staff-profile]').forEach((button) => {
                button.addEventListener('click', () => {
                    openProfileModal(button.closest('[data-competency-row]'), button);
                });
            });

            profileModal?.querySelectorAll('[data-profile-close]').forEach((button) => {
                button.addEventListener('click', () => closeProfileModal());
            });

            profileModal?.addEventListener('click', (event) => {
                if (profilePanel && !profilePanel.contains(event.target)) {
                    closeProfileModal();
                }
            });

            profileModal?.addEventListener('keydown', (event) => trapTab(event, profileModal, profilePanel));

            /* ---------- Assign modal ---------- */
            const syncAssignSelection = () => {
                const checked = [...optionsWrap.querySelectorAll('input[type="checkbox"]:not(:disabled):checked')];

                if (selectedSkillsCount) {
                    selectedSkillsCount.textContent = `${checked.length} selected`;
                }

                if (saveButton) {
                    saveButton.disabled = checked.length === 0;
                }
            };

            const closeAssignModal = () => {
                if (!modal) return;

                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                unlockScroll();

                if (activeTrigger && document.contains(activeTrigger)) {
                    activeTrigger.focus({ preventScroll: true });
                }

                activeTrigger = null;
                activeRows = [];
            };

            function openAssignModal(targetRows) {
                const url = new URL(@json(route('office-head.trainings')));
                url.searchParams.set('tab', 'assigned-to-staff');
                targetRows.forEach((row) => url.searchParams.append('staff', row.dataset.name));
                window.location.href = url.toString();
            }

            selectAll?.addEventListener('change', () => {
                visibleRows().forEach((row) => {
                    const checkbox = row.querySelector('[data-staff-select]');
                    if (checkbox) checkbox.checked = selectAll.checked;
                });

                syncSelection();
            });

            rows.forEach((row) => {
                row.querySelector('[data-staff-select]')?.addEventListener('change', syncSelection);
            });

            searchInput?.addEventListener('input', applyFilters);
            filterSelect?.addEventListener('change', applyFilters);

            const resetFilters = () => {
                if (searchInput) searchInput.value = '';
                if (filterSelect) filterSelect.value = '';
                applyFilters();
                searchInput?.focus();
            };

            clearButton?.addEventListener('click', resetFilters);
            emptyClearButton?.addEventListener('click', resetFilters);

            document.querySelectorAll('[data-assign-staff]').forEach((button) => {
                button.addEventListener('click', () => {
                    const row = button.closest('[data-competency-row]');

                    if (row) {
                        openAssignModal([row], button);
                    }
                });
            });

            assignSelectedButton?.addEventListener('click', () => {
                const selectedRows = rows.filter((row) => row.querySelector('[data-staff-select]')?.checked);

                if (selectedRows.length > 0) {
                    openAssignModal(selectedRows, assignSelectedButton);
                }
            });

            optionsWrap?.addEventListener('change', syncAssignSelection);

            modal?.querySelectorAll('[data-assign-close]').forEach((button) => {
                button.addEventListener('click', closeAssignModal);
            });

            modal?.addEventListener('click', (event) => {
                if (modalPanel && !modalPanel.contains(event.target)) {
                    closeAssignModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;

                if (modal && !modal.classList.contains('hidden')) {
                    closeAssignModal();
                } else if (profileModal && !profileModal.classList.contains('hidden')) {
                    closeProfileModal();
                }
            });

            modal?.addEventListener('keydown', (event) => trapTab(event, modal, modalPanel));

            saveButton?.addEventListener('click', () => {
                const selectedSkills = [...optionsWrap.querySelectorAll('input[type="checkbox"]:not(:disabled):checked')]
                    .map((checkbox) => checkbox.value);

                if (selectedSkills.length === 0 || activeRows.length === 0) return;

                const staffCount = activeRows.length;

                activeRows.forEach((row) => {
                    const skills = getSkills(row);

                    selectedSkills.forEach((skill) => {
                        if (!skills.includes(skill)) skills.push(skill);
                    });

                    setSkills(row, skills);
                });

                closeAssignModal();

                rows.forEach((row) => {
                    const checkbox = row.querySelector('[data-staff-select]');
                    if (checkbox) checkbox.checked = false;
                });

                applyFilters();
                showToast(`${selectedSkills.length} ${selectedSkills.length === 1 ? 'competency' : 'competencies'} added to ${staffCount} ${staffCount === 1 ? 'staff member' : 'staff members'}.`);
            });

            applyFilters();
        });
    </script>
@endpush