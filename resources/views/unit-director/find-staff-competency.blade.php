@extends('layouts.unit-director')

@section('title', 'Find My Competency | SDU-STMS')

@push('styles')
    @vite('resources/css/unit-director/find-staff-competency.css')
@endpush

@section('content')
    @php
        if (false) {
        /*
         * PROTOTYPE DATA — replace with data from your controller / database.
         * Pass these three arrays from the controller and delete this block:
         *   $competencies, $knowledgeAreas, $staffMembers
         */
        $competencies = [
            ['id' => 'sk-01', 'name' => 'Project Planning',        'category' => 'Project Management'],
            ['id' => 'sk-02', 'name' => 'Community Facilitation',  'category' => 'Peace Education & Advocacy'],
            ['id' => 'sk-03', 'name' => 'Program Evaluation',      'category' => 'Project Management'],
            ['id' => 'sk-04', 'name' => 'Volunteer Coordination',  'category' => 'Leadership & Governance'],
            ['id' => 'sk-05', 'name' => 'Digital Records Handling', 'category' => 'Other'],
        ];

        $knowledgeAreas = [
            ['id' => 'kn-01', 'name' => 'Cultural Heritage Documentation', 'category' => 'Cultural Heritage & Arts'],
            ['id' => 'kn-02', 'name' => 'Environmental Policy Basics',     'category' => 'Environmental Stewardship'],
        ];

        $staffMembers = [
            [
                'id' => 1,
                'name' => 'Carlos Miguel V. Tingson',
                'office' => 'ACCA',
                'skills' => ['sk-01', 'sk-03'],
                'knowledge' => ['kn-01'],
                'trainings' => [
                    ['title' => 'Livelihood Program Design Workshop', 'date' => 'Jun 3, 2026', 'role' => 'Documenter', 'category' => 'Peace Education & Advocacy'],
                    ['title' => 'Program Evaluation in Practice', 'date' => 'Nov 11, 2025', 'role' => 'Organizer', 'category' => 'Environmental Stewardship'],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Elena Mae R. Castro',
                'office' => 'ACCA',
                'skills' => ['sk-02', 'sk-04', 'sk-01'],
                'knowledge' => [],
                'trainings' => [
                    ['title' => 'Volunteer Coordination Fundamentals', 'date' => 'Sep 24, 2026', 'role' => 'Organizer', 'category' => 'Other'],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Gabriel H. Luna',
                'office' => 'SDU',
                'skills' => ['sk-05', 'sk-03'],
                'knowledge' => ['kn-02', 'kn-01'],
                'trainings' => [],
            ],
        ];

        // Swap for route('director.training-assignments') when the route exists.
        $assignUrl = url('director/training-assignments');
        }
    @endphp

    <!-- Header -->
    <header class="no-print bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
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
                        Find Staff by Competency
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Match staff members to competencies for assignments and capacity planning.
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 px-4 pb-12 pt-2 sm:px-6 lg:px-8">
        <section class="mt-4 rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
            <div class="min-w-0">
                <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                    Competency matching
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-500">
                    Select a competency to see the staff who currently hold it.
                </p>
            </div>

            <!-- Competency filter -->
            <div class="mt-4 flex flex-wrap items-end gap-4">
                <div class="w-full sm:max-w-md">
                    <label for="competencySelect" class="mb-1 block text-[11px] font-bold text-[#1B2559]">
                        Competency
                    </label>
                    <div class="relative">
                        <select
                            id="competencySelect"
                            class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white
                                   pl-3 pr-9 text-[13px] text-[#1B2559] shadow-sm transition
                                   hover:border-[#2A35A8] focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="">Select a competency</option>
                            <optgroup label="Competencies">
                                @foreach ($competencies as $item)
                                    <option value="{{ $item['id'] }}">{{ $item['name'] }} ({{ $item['category'] }})</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Knowledge">
                                @foreach ($knowledgeAreas as $item)
                                    <option value="{{ $item['id'] }}">{{ $item['name'] }} ({{ $item['category'] }})</option>
                                @endforeach
                            </optgroup>
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>
                </div>

                <button
                    type="button"
                    id="assignSelectedButton"
                    class="no-print ml-auto inline-flex h-10 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                           text-[12px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40
                           disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-[#10B981]"
                    disabled
                >
                    <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i>
                    <span id="assignSelectedLabel">Assign selected</span>
                </button>
            </div>

            <p id="competencyResultMeta" class="mt-4 text-[13px] text-slate-500" aria-live="polite">
                Choose a competency to display matching staff.
            </p>

            <!-- Results table -->
            <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200 shadow-sm">
                <table class="competency-responsive-table w-full min-w-[900px] table-fixed border-collapse text-left">
                    <colgroup>
                        <col style="width: 3.5rem">
                        <col style="width: 24%">
                        <col style="width: 9rem">
                        <col>
                        <col style="width: 8rem">
                    </colgroup>

                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-10 border-b border-slate-200 pl-4 pr-2">
                                <input
                                    type="checkbox"
                                    id="selectAllStaff"
                                    aria-label="Select all staff"
                                    class="h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#10B981]"
                                    disabled
                                >
                            </th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Office</th>
                            <th scope="col" class="h-10 border-b border-slate-200 px-3 text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">All competencies</th>
                            <th scope="col" class="no-print h-10 border-b border-slate-200 px-3 pr-6 text-right text-[11px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                        </tr>
                    </thead>

                    <tbody id="competencyBody">
                        <tr class="competency-empty-row">
                            <td colspan="5" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                No competency selected.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Staff details modal -->
    <div
        id="staffDetailsModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="staffDetailsTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="max-h-[90vh] w-full max-w-3xl scale-95 overflow-y-auto rounded-2xl border-[3px] border-[#1A237E]
                   bg-white shadow-2xl transition-transform duration-200"
        >
            <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-7">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="user-round" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="staffDetailsTitle" class="truncate text-[20px] font-bold leading-tight text-[#1B2559]">
                            Staff details
                        </h2>
                        <p class="mt-0.5 text-[12px] leading-snug text-slate-500">
                            Competencies, knowledge, and training history.
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    data-modal-close
                    aria-label="Close staff details"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-50 text-[#1B2559]
                           transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2
                           focus-visible:ring-[#4318FF]/40"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </header>

            <div class="space-y-4 p-5 sm:p-6">
                <div class="grid gap-3 sm:grid-cols-2">
                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Name</h3>
                        <p id="detailName" class="mt-1 text-[14px] font-semibold text-[#1B2559]"></p>
                    </section>
                    <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                        <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Office</h3>
                        <p id="detailOffice" class="mt-1 text-[14px] font-semibold text-[#1B2559]"></p>
                    </section>
                </div>

                <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                    <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                        <i data-lucide="award" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                        Competencies
                    </h3>
                    <div id="detailSkills" class="mt-3 flex flex-wrap gap-1.5"></div>
                </section>

                <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                    <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                        <i data-lucide="book-open" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                        Knowledge
                    </h3>
                    <div id="detailKnowledge" class="mt-3 flex flex-wrap gap-1.5"></div>
                </section>

                <section class="rounded-xl border border-[#E0E7FF] bg-[#FAFAFF] p-4">
                    <h3 class="flex items-center gap-2 text-[13px] font-bold text-[#1B2559]">
                        <i data-lucide="graduation-cap" class="h-4 w-4 text-[#4318FF]" aria-hidden="true"></i>
                        Training history
                    </h3>
                    <div id="detailTrainings" class="mt-3"></div>
                </section>

                <div class="flex justify-end gap-2 pt-1">
                    <button
                        type="button"
                        data-modal-close
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#707EAE] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#5f6c99]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#707EAE]/40"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        Close
                    </button>
                    <button
                        type="button"
                        id="assignFromModalButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="user-plus" class="h-4 w-4" aria-hidden="true"></i>
                        Assign training
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback toast -->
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
            /* ------------------------------------------------------------
               Data (from Blade / controller)
            ------------------------------------------------------------ */
            const competencies = @json($competencies);
            const knowledgeAreas = @json($knowledgeAreas);
            const staffMembers = @json($staffMembers);
            const assignUrl = @json($assignUrl);

            const skillById = new Map(competencies.map((item) => [item.id, item]));
            const knowledgeById = new Map(knowledgeAreas.map((item) => [item.id, item]));
            const labelFor = (id) => (skillById.get(id) ?? knowledgeById.get(id))?.name ?? id;

            /* ------------------------------------------------------------
               Elements
            ------------------------------------------------------------ */
            const select = document.getElementById('competencySelect');
            const body = document.getElementById('competencyBody');
            const meta = document.getElementById('competencyResultMeta');
            const selectAll = document.getElementById('selectAllStaff');
            const assignSelectedButton = document.getElementById('assignSelectedButton');
            const assignSelectedLabel = document.getElementById('assignSelectedLabel');
            const assignFromModalButton = document.getElementById('assignFromModalButton');

            let currentRows = [];
            let modalStaff = null;

            /* ------------------------------------------------------------
               Helpers
            ------------------------------------------------------------ */
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const skillBadge = (text) => `
                <span class="inline-flex items-center rounded-full bg-[#0D9488] px-2.5 py-1 text-[11px] font-bold leading-none text-white">${escapeHtml(text)}</span>`;

            const knowledgeBadge = (text) => `
                <span class="inline-flex items-center rounded-full bg-[#4318FF] px-2.5 py-1 text-[11px] font-bold leading-none text-white">${escapeHtml(text)}</span>`;

            const emptyDash = '<span class="text-[13px] text-slate-400">—</span>';

            const officePill = (office) => `
                <span class="inline-flex items-center rounded-full bg-[#EEF2FF] px-2.5 py-1 text-[11px] font-bold leading-none text-[#1A237E]">${escapeHtml(office || '—')}</span>`;

            const refreshIcons = () => {
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            };

            /* ------------------------------------------------------------
               Toast
            ------------------------------------------------------------ */
            const toast = document.getElementById('competencyToast');
            const toastText = document.getElementById('competencyToastText');
            let toastTimer = null;

            const showToast = (message) => {
                if (!toast || !toastText) return;

                toastText.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3600);
            };

            /* ------------------------------------------------------------
               Modals
            ------------------------------------------------------------ */
            let lastOpener = null;

            const openModal = (id, opener) => {
                const modal = document.getElementById(id);

                if (!modal) return;

                lastOpener = opener || null;
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('[data-modal-panel]')?.classList.replace('scale-95', 'scale-100');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                modal.querySelector('[data-modal-close]')?.focus();
            };

            const closeModal = (modal) => {
                if (!modal) return;

                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('[data-modal-panel]')?.classList.replace('scale-100', 'scale-95');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                lastOpener?.focus();
            };

            document.querySelectorAll('[data-modal]').forEach((modal) => {
                modal.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', () => closeModal(modal));
                });

                modal.addEventListener('click', (event) => {
                    if (event.target === modal) closeModal(modal);
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;

                document.querySelectorAll('[data-modal][aria-hidden="false"]').forEach(closeModal);
            });

            /* ------------------------------------------------------------
               Assign flow
            ------------------------------------------------------------ */
            const goToAssign = (names) => {
                const valid = names.filter(Boolean);

                if (!valid.length) return;

                window.location.href = `${assignUrl}?staff=${valid.map(encodeURIComponent).join(',')}`;
            };

            const getCheckedBoxes = () => [...body.querySelectorAll('.row-assign-check:checked')];

            const syncSelection = () => {
                const boxes = [...body.querySelectorAll('.row-assign-check')];
                const checked = getCheckedBoxes();

                assignSelectedButton.disabled = checked.length === 0;
                assignSelectedLabel.textContent = checked.length
                    ? `Assign selected (${checked.length})`
                    : 'Assign selected';

                selectAll.disabled = boxes.length === 0;
                selectAll.checked = boxes.length > 0 && checked.length === boxes.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < boxes.length;
            };

            selectAll.addEventListener('change', () => {
                body.querySelectorAll('.row-assign-check').forEach((box) => {
                    box.checked = selectAll.checked;
                });
                syncSelection();
            });

            assignSelectedButton.addEventListener('click', () => {
                const names = getCheckedBoxes().map((box) => staffMembers.find((s) => s.id === Number(box.value))?.name);

                if (!names.length) {
                    showToast('Select at least one staff member to assign.');
                    return;
                }

                goToAssign(names);
            });

            assignFromModalButton.addEventListener('click', () => {
                if (modalStaff) goToAssign([modalStaff.name]);
            });

            /* ------------------------------------------------------------
               Results table
            ------------------------------------------------------------ */
            const renderEmpty = (message) => {
                body.innerHTML = `
                    <tr class="competency-empty-row">
                        <td colspan="5" class="px-4 py-10 text-center text-[13px] text-slate-500">${escapeHtml(message)}</td>
                    </tr>`;
            };

            const renderMatches = () => {
                const id = select.value;

                if (!id) {
                    currentRows = [];
                    renderEmpty('No competency selected.');
                    meta.textContent = 'Choose a competency to display matching staff.';
                    syncSelection();
                    return;
                }

                currentRows = staffMembers
                    .filter((staff) => [...staff.skills, ...staff.knowledge].includes(id))
                    .sort((a, b) => a.name.localeCompare(b.name));

                const label = labelFor(id);

                meta.textContent = currentRows.length
                    ? `${currentRows.length} staff member${currentRows.length === 1 ? '' : 's'} with “${label}”.`
                    : `No staff currently mapped to “${label}”.`;

                if (!currentRows.length) {
                    renderEmpty('No matching staff.');
                    syncSelection();
                    return;
                }

                body.innerHTML = currentRows.map((staff) => {
                    const badges = [
                        ...staff.skills.map((skill) => skillBadge(labelFor(skill))),
                        ...staff.knowledge.map((item) => knowledgeBadge(labelFor(item))),
                    ].join('');

                    return `
                        <tr
                            class="competency-row border-t border-slate-100 transition-colors odd:bg-white even:bg-slate-50/40 hover:bg-[#F4F7FF]"
                            data-staff-id="${staff.id}"
                            tabindex="0"
                            aria-label="View details for ${escapeHtml(staff.name)}"
                        >
                            <td class="px-3 py-3 pl-4 align-middle">
                                <input
                                    type="checkbox"
                                    value="${staff.id}"
                                    aria-label="Select ${escapeHtml(staff.name)}"
                                    class="row-assign-check h-4 w-4 cursor-pointer rounded border-slate-300 accent-[#10B981]"
                                >
                            </td>
                            <td class="break-words px-3 py-3 align-middle text-[13px] font-semibold leading-[18px] text-[#1B2559]">${escapeHtml(staff.name)}</td>
                            <td class="px-3 py-3 align-middle">${officePill(staff.office)}</td>
                            <td class="px-3 py-3 align-middle">
                                <div class="flex flex-wrap gap-1.5">${badges || emptyDash}</div>
                            </td>
                            <td class="no-print px-3 py-3 align-middle">
                                <div class="flex justify-end pr-3">
                                    <button
                                        type="button"
                                        data-assign-row
                                        class="inline-flex shrink-0 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg bg-[#10B981] px-2.5 py-2
                                               text-[11px] font-bold leading-none text-white shadow-sm transition hover:bg-[#059669]
                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                    >
                                        <i data-lucide="user-plus" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                        <span>Assign</span>
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                }).join('');

                refreshIcons();
                syncSelection();
            };

            select.addEventListener('change', renderMatches);

            /* ------------------------------------------------------------
               Staff details modal
            ------------------------------------------------------------ */
            const openStaffDetails = (staff, opener) => {
                modalStaff = staff;

                document.getElementById('staffDetailsTitle').textContent = staff.name;
                document.getElementById('detailName').textContent = staff.name;
                document.getElementById('detailOffice').textContent = staff.office || '—';

                document.getElementById('detailSkills').innerHTML = staff.skills.length
                    ? staff.skills.map((id) => skillBadge(labelFor(id))).join('')
                    : emptyDash;

                document.getElementById('detailKnowledge').innerHTML = staff.knowledge.length
                    ? staff.knowledge.map((id) => knowledgeBadge(labelFor(id))).join('')
                    : emptyDash;

                document.getElementById('detailTrainings').innerHTML = staff.trainings.length
                    ? `
                        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                            <table class="w-full min-w-[520px] border-collapse text-left">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-8 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                        <th scope="col" class="h-8 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="h-8 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                        <th scope="col" class="h-8 px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${staff.trainings.map((training) => `
                                        <tr class="border-t border-slate-100">
                                            <td class="px-3 py-2 text-[12px] font-semibold text-[#1B2559]">${escapeHtml(training.title)}</td>
                                            <td class="px-3 py-2 text-[11px] text-slate-600">${escapeHtml(training.date)}</td>
                                            <td class="px-3 py-2 text-[11px] text-slate-600">${escapeHtml(training.role)}</td>
                                            <td class="px-3 py-2 text-[11px] text-slate-600">${escapeHtml(training.category || '—')}</td>
                                        </tr>`).join('')}
                                </tbody>
                            </table>
                        </div>`
                    : '<p class="text-[13px] text-slate-500">No training history available.</p>';

                refreshIcons();
                openModal('staffDetailsModal', opener);
            };

            const findStaffFromRow = (row) => staffMembers.find((s) => s.id === Number(row?.dataset.staffId));

            // One delegated listener for the whole table body.
            body.addEventListener('click', (event) => {
                const row = event.target.closest('tr[data-staff-id]');

                if (!row) return;

                const staff = findStaffFromRow(row);

                if (!staff) return;

                if (event.target.closest('[data-assign-row]')) {
                    goToAssign([staff.name]);
                    return;
                }

                if (event.target.closest('input, button')) return;

                openStaffDetails(staff, row);
            });

            body.addEventListener('change', (event) => {
                if (event.target.classList.contains('row-assign-check')) {
                    syncSelection();
                }
            });

            body.addEventListener('keydown', (event) => {
                if (event.target.tagName !== 'TR') return;
                if (event.key !== 'Enter' && event.key !== ' ') return;

                event.preventDefault();

                const staff = findStaffFromRow(event.target);

                if (staff) openStaffDetails(staff, event.target);
            });

            renderMatches();
        });
    </script>
@endpush