@extends('layouts.unit-director')

@php
    if (false) {
    $catalogSections = [
        'training-categories' => [
            'label' => 'Training Categories',
            'icon' => 'tags',
            'route' => 'unit-director.catalogs.training-categories',
            'title' => 'Training Categories',
            'subtitle' => 'Create, rename, and deactivate category values used in training dropdowns across Staff Training and Management System.',
            'card_title' => 'Category management',
            'helper' => 'Inactive categories are hidden from dropdowns but preserved in historical records.',
            'usage' => 'training dropdowns',
            'add_label' => 'New category name',
            'add_button' => 'Add category',
            'placeholder' => 'e.g. Youth Development',
            'singular' => 'category',
            'plural' => 'categories',
            'items' => [
                ['id' => 'training-category-1', 'name' => 'Community Organizing', 'active' => true],
            ],
        ],
        'knowledge-categories' => [
            'label' => 'Knowledge Categories',
            'icon' => 'book-open',
            'route' => 'unit-director.catalogs.knowledge-categories',
            'title' => 'Knowledge Categories',
            'subtitle' => 'Create, rename, and deactivate knowledge categories used to organize reference materials across Staff Training and Management System.',
            'card_title' => 'Category management',
            'helper' => 'Inactive categories are hidden from dropdowns but preserved in historical records.',
            'usage' => 'knowledge dropdowns',
            'add_label' => 'New category name',
            'add_button' => 'Add category',
            'placeholder' => 'e.g. Policy and Governance',
            'singular' => 'category',
            'plural' => 'categories',
            'items' => [
                ['id' => 'knowledge-category-1', 'name' => 'Records Management', 'active' => true],
            ],
        ],
        'competencies' => [
            'label' => 'Competencies',
            'icon' => 'badge-check',
            'route' => 'unit-director.catalogs.competencies',
            'title' => 'Competencies',
            'subtitle' => 'Create, rename, and deactivate competency values used in staff competency assessments across Staff Training and Management System.',
            'card_title' => 'Competency management',
            'helper' => 'Inactive competencies are hidden from dropdowns but preserved in historical records.',
            'usage' => 'competency dropdowns',
            'add_label' => 'New competency name',
            'add_button' => 'Add competency',
            'placeholder' => 'e.g. Data Analysis',
            'singular' => 'competency',
            'plural' => 'competencies',
            'items' => [
                ['id' => 'competency-1', 'name' => 'Written Communication', 'active' => true],
            ],
        ],
    ];

    $catalogKey = $section ?? 'training-categories';
    $catalogKey = array_key_exists($catalogKey, $catalogSections) ? $catalogKey : 'training-categories';
    $page = $catalogSections[$catalogKey];
    $totalCount = count($page['items']);
    }
@endphp

@section('title', $page['title'] . ' | SDU-STMS')

@push('styles')
    <style>
        .catalog-scroll {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f1f3f9;
        }

        .catalog-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .catalog-scroll::-webkit-scrollbar-track {
            border-radius: 9999px;
            background: #f1f3f9;
        }

        .catalog-scroll::-webkit-scrollbar-thumb {
            border-radius: 9999px;
            background: #9ca3af;
        }

        .catalog-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: var(--sdu-text-10);
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .catalog-status--active {
            background: #D1FAE5;
            color: #047857;
        }

        .catalog-status--inactive {
            background: #F1F5F9;
            color: #64748B;
        }

        .catalog-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: currentColor;
        }

        .catalog-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 32px;
            padding: 0 10px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: var(--sdu-text-11);
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background 150ms ease, color 150ms ease;
        }

        .catalog-btn svg {
            width: 14px;
            height: 14px;
        }

        .catalog-btn--rename {
            background: #4318FF;
            color: #fff;
        }

        .catalog-btn--rename:hover {
            background: #3510D6;
        }

        .catalog-btn--danger {
            background: #EF4444;
            color: #fff;
        }

        .catalog-btn--danger:hover {
            background: #DC2626;
        }

        .catalog-btn--success {
            background: #10B981;
            color: #fff;
        }

        .catalog-btn--success:hover {
            background: #059669;
        }

        .catalog-btn--add {
            height: 40px;
            padding: 0 18px;
            font-size: var(--sdu-text-12);
        }

        .catalog-btn:focus-visible {
            outline: 2px solid rgba(26, 35, 126, 0.55);
            outline-offset: 2px;
        }

        .catalog-row.is-inactive .catalog-name {
            color: #94A3B8;
        }

        @media (prefers-reduced-motion: reduce) {
            .catalog-row,
            .catalog-btn {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1 lg:pr-56">
                <x-unit-director-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        {{ $page['title'] }}
                    </h1>
                    <p class="mt-1 max-w-[780px] text-balance text-[14px] font-bold leading-snug text-[#1B2559]">
                        {{ $page['subtitle'] }}
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <!-- Catalog subpages -->
        <nav aria-label="Catalog subpages" class="mb-4 flex flex-wrap items-center gap-2">
            @foreach ($catalogSections as $key => $catalog)
                <a
                    href="{{ route($catalog['route']) }}"
                    @if ($key === $catalogKey) aria-current="page" @endif
                    @class([
                        'inline-flex h-8 items-center gap-1.5 rounded-full border px-3 text-[11px] font-bold transition',
                        'border-[#1A237E] bg-[#1A237E] text-white shadow-sm' => $key === $catalogKey,
                        'border-slate-300 bg-white text-[#1B2559] hover:border-[#1A237E] hover:bg-[#F8FAFF]' => $key !== $catalogKey,
                    ])
                >
                    <i data-lucide="{{ $catalog['icon'] }}" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    {{ $catalog['label'] }}
                </a>
            @endforeach
        </nav>

        <section aria-labelledby="catalogHeading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 id="catalogHeading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                                {{ $page['card_title'] }}
                            </h2>

                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF2FF] px-2.5 py-1 text-[10px] font-bold leading-none text-[#1A237E]">
                                <i data-lucide="layers" class="h-3 w-3" aria-hidden="true"></i>
                                <span id="catalogCountText">{{ $totalCount }} {{ $totalCount === 1 ? $page['singular'] : $page['plural'] }}</span>
                            </span>
                        </div>

                        <p class="mt-1 text-[12px] leading-snug text-slate-500">
                            {{ $page['helper'] }}
                        </p>
                    </div>
                </div>

                <!-- Add form -->
                <form id="addCategoryForm" class="mt-4" novalidate>
                    <label for="newCategoryName" class="text-[11px] font-bold text-[#1B2559]">
                        {{ $page['add_label'] }}
                    </label>

                    <div class="mt-1.5 flex flex-col gap-2 sm:flex-row">
                        <input
                            type="text"
                            id="newCategoryName"
                            name="newCategoryName"
                            maxlength="60"
                            autocomplete="off"
                            placeholder="{{ $page['placeholder'] }}"
                            class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px]
                                   text-[#1B2559] shadow-sm transition placeholder:text-slate-400 focus:border-[#1A237E]
                                   focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20 sm:flex-1"
                            aria-describedby="addCategoryError"
                        >

                        <button type="submit" class="catalog-btn catalog-btn--success catalog-btn--add shrink-0">
                            <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                            {{ $page['add_button'] }}
                        </button>
                    </div>

                    <p id="addCategoryError" class="mt-1.5 hidden text-[11px] font-semibold text-[#DC2626]" role="alert"></p>
                </form>

                <!-- Catalog table -->
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="overflow-x-auto">
                        <div class="catalog-scroll max-h-[420px] overflow-y-auto">
                            <table class="w-full min-w-[880px] border-collapse text-left">
                                <thead>
                                    <tr>
                                        <th scope="col" class="sticky top-0 z-10 w-[54%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[20%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Status</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[26%] bg-[#F4F7FE] px-4 py-3 text-right text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="catalogBody">
                                    @foreach ($page['items'] as $item)
                                        <tr
                                            class="catalog-row border-t border-slate-200 transition-colors hover:bg-[#FAFBFF] {{ $item['active'] ? '' : 'is-inactive' }}"
                                            data-row-id="{{ $item['id'] }}"
                                            data-name="{{ $item['name'] }}"
                                            data-active="{{ $item['active'] ? '1' : '0' }}"
                                        >
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                <span class="catalog-name">{{ $item['name'] }}</span>
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <span
                                                    data-status
                                                    class="catalog-status {{ $item['active'] ? 'catalog-status--active' : 'catalog-status--inactive' }}"
                                                >
                                                    <span class="catalog-dot" aria-hidden="true"></span>
                                                    {{ $item['active'] ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 text-right">
                                                <div class="inline-flex flex-nowrap items-center justify-end gap-1.5">
                                                    <button
                                                        type="button"
                                                        data-rename
                                                        class="catalog-btn catalog-btn--rename"
                                                        aria-label="Rename {{ $item['name'] }}"
                                                    >
                                                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        Rename
                                                    </button>

                                                    <button
                                                        type="button"
                                                        data-toggle-active
                                                        class="catalog-btn {{ $item['active'] ? 'catalog-btn--danger' : 'catalog-btn--success' }}"
                                                        aria-label="{{ $item['active'] ? 'Deactivate' : 'Activate' }} {{ $item['name'] }}"
                                                    >
                                                        <i data-lucide="{{ $item['active'] ? 'ban' : 'rotate-ccw' }}" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        {{ $item['active'] ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr id="catalogEmptyRow" class="hidden">
                                        <td colspan="3" class="px-4 py-12 text-center">
                                            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#F4F7FE] text-slate-400">
                                                <i data-lucide="library" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <p class="mt-2 text-[12px] font-bold text-[#1B2559]">No entries yet</p>
                                            <p class="mt-0.5 text-[11px] text-slate-500">Add a name above to get started.</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </article>
        </section>
    </main>

    <!-- Rename modal -->
    <div
        id="renameModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[500px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="renameTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="pencil" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="renameTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Rename {{ $page['singular'] }}
                        </h2>
                        <p class="mt-1 text-[11px] leading-snug text-slate-500">
                            Update the display name used in {{ $page['usage'] }}.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close rename dialog"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <form id="renameForm" class="mt-5" novalidate>
                    <label for="renameInput" class="text-[11px] font-bold text-[#1B2559]">New name</label>
                    <input
                        type="text"
                        id="renameInput"
                        maxlength="60"
                        autocomplete="off"
                        required
                        class="mt-1.5 h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px]
                               text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                               focus:ring-2 focus:ring-[#1A237E]/20"
                        aria-describedby="renameError"
                    >

                    <p id="renameError" class="mt-1.5 hidden text-[11px] font-semibold text-[#DC2626]" role="alert"></p>

                    <div class="mt-5 flex justify-end gap-2">
                        <button
                            type="button"
                            data-modal-close
                            class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4
                                   text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-slate-400/40"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="catalog-btn catalog-btn--rename"
                        >
                            <i data-lucide="check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Deactivate modal -->
    <div
        id="deactivateModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[460px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="deactivateTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
                        <i data-lucide="ban" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="deactivateTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Deactivate {{ $page['singular'] }}?
                        </h2>
                        <p class="mt-1 text-[11px] leading-snug text-slate-500">
                            You can activate it again at any time.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close deactivate dialog"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <p class="mt-4 text-[12px] leading-relaxed text-slate-600">
                    <strong id="deactivateName" class="font-bold text-[#1B2559]"></strong>
                    will be hidden from {{ $page['usage'] }}. Historical records keep the label, so past
                    entries stay intact.
                </p>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        data-modal-close
                        class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        Cancel
                    </button>

                    <button type="button" id="deactivateConfirm" class="catalog-btn catalog-btn--danger">
                        <i data-lucide="ban" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Deactivate
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback toast -->
    <div
        id="catalogToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[360px] rounded-lg border border-[#10B981]
               bg-white px-4 py-3 text-[12px] font-bold text-[#1B2559] shadow-xl"
    ></div>
@endsection

@push('scripts')
    <script>
        (() => {
            const singular = @json($page['singular']);
            const plural = @json($page['plural']);
            const sectionLabel = @json($page['label']);
            const usage = @json($page['usage']);
            const csrfToken = @json(csrf_token());
            const storeUrl = @json(route('unit-director.catalogs.store', ['section' => $catalogKey]));
            const updateUrlTemplate = @json(route('unit-director.catalogs.update', ['section' => $catalogKey, 'category' => '__ID__']));

            const body = document.getElementById('catalogBody');
            const addForm = document.getElementById('addCategoryForm');
            const addInput = document.getElementById('newCategoryName');
            const addError = document.getElementById('addCategoryError');
            const renameForm = document.getElementById('renameForm');
            const renameInput = document.getElementById('renameInput');
            const renameError = document.getElementById('renameError');
            const deactivateConfirm = document.getElementById('deactivateConfirm');
            const deactivateName = document.getElementById('deactivateName');
            const countText = document.getElementById('catalogCountText');
            const emptyRow = document.getElementById('catalogEmptyRow');
            const toast = document.getElementById('catalogToast');

            let renameRow = null;
            let deactivateRow = null;
            let toastTimer = null;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const refreshIcons = () => window.lucide?.createIcons?.();

            const showToast = (message) => {
                if (!toast) return;

                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3400);
            };

            // ----- Modal plumbing -----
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

            const renameModal = setupModal(document.getElementById('renameModal'));
            const deactivateModal = setupModal(document.getElementById('deactivateModal'));

            // ----- Row helpers -----
            const rows = () => [...body.querySelectorAll('tr[data-row-id]')];

            const existingNames = (except = null) => rows()
                .filter((row) => row !== except)
                .map((row) => row.dataset.name.toLowerCase());

            const updateCount = () => {
                const count = rows().length;

                countText.textContent = `${count} ${count === 1 ? singular : plural}`;
                emptyRow.classList.toggle('hidden', count !== 0);
            };

            const insertSorted = (row) => {
                const name = row.dataset.name.toLowerCase();
                const next = rows().find((existing) => existing !== row && existing.dataset.name.toLowerCase() > name);

                body.insertBefore(row, next || emptyRow);
            };

            const setActive = (row, active) => {
                row.dataset.active = active ? '1' : '0';
                row.classList.toggle('is-inactive', !active);

                const status = row.querySelector('[data-status]');
                if (status) {
                    status.className = `catalog-status ${active ? 'catalog-status--active' : 'catalog-status--inactive'}`;
                    status.innerHTML = `<span class="catalog-dot" aria-hidden="true"></span>${active ? 'Active' : 'Inactive'}`;
                }

                const toggle = row.querySelector('[data-toggle-active]');
                if (toggle) {
                    toggle.classList.toggle('catalog-btn--danger', active);
                    toggle.classList.toggle('catalog-btn--success', !active);
                    toggle.innerHTML = `<i data-lucide="${active ? 'ban' : 'rotate-ccw'}" class="h-3.5 w-3.5" aria-hidden="true"></i>${active ? 'Deactivate' : 'Activate'}`;
                    toggle.setAttribute('aria-label', `${active ? 'Deactivate' : 'Activate'} ${row.dataset.name}`);
                }

                refreshIcons();
            };

            const createRow = (item) => {
                const row = document.createElement('tr');
                row.className = 'catalog-row border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]';
                if (!item.active) row.classList.add('is-inactive');

                row.dataset.rowId = item.id;
                row.dataset.name = item.name;
                row.dataset.active = item.active ? '1' : '0';

                row.innerHTML = `
                    <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                        <span class="catalog-name">${escapeHtml(item.name)}</span>
                    </td>
                    <td class="px-4 py-3.5">
                        <span data-status class="catalog-status ${item.active ? 'catalog-status--active' : 'catalog-status--inactive'}">
                            <span class="catalog-dot" aria-hidden="true"></span>
                            ${item.active ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <div class="inline-flex flex-nowrap items-center justify-end gap-1.5">
                            <button type="button" data-rename class="catalog-btn catalog-btn--rename" aria-label="Rename ${escapeHtml(item.name)}">
                                <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Rename
                            </button>
                            <button type="button" data-toggle-active class="catalog-btn ${item.active ? 'catalog-btn--danger' : 'catalog-btn--success'}" aria-label="${item.active ? 'Deactivate' : 'Activate'} ${escapeHtml(item.name)}">
                                <i data-lucide="${item.active ? 'ban' : 'rotate-ccw'}" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                ${item.active ? 'Deactivate' : 'Activate'}
                            </button>
                        </div>
                    </td>
                `;

                return row;
            };

            // ----- Add -----
            const showAddError = (message) => {
                addError.textContent = message;
                addError.classList.remove('hidden');
                addInput.setAttribute('aria-invalid', 'true');
                addInput.focus({ preventScroll: true });
            };

            const clearAddError = () => {
                addError.textContent = '';
                addError.classList.add('hidden');
                addInput.removeAttribute('aria-invalid');
            };

            addInput?.addEventListener('input', clearAddError);

            addForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                const name = addInput.value.trim().replace(/\s+/g, ' ');

                if (name.length < 2) {
                    showAddError(`Enter a ${singular} name.`);
                    return;
                }

                if (existingNames().includes(name.toLowerCase())) {
                    showAddError(`That ${singular} already exists.`);
                    return;
                }

                clearAddError();

                try {
                    const response = await fetch(storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ name }),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        showAddError(data.errors?.name?.[0] || data.message || `Unable to add ${singular}.`);
                        return;
                    }

                    showToast(data.message || `${name} added to ${sectionLabel}.`);
                    window.setTimeout(() => window.location.reload(), 350);
                } catch (error) {
                    showAddError(`Unable to add ${singular}.`);
                }
            });

            // ----- Rename -----
            const showRenameError = (message) => {
                renameError.textContent = message;
                renameError.classList.remove('hidden');
                renameInput.setAttribute('aria-invalid', 'true');
                renameInput.focus({ preventScroll: true });
            };

            const clearRenameError = () => {
                renameError.textContent = '';
                renameError.classList.add('hidden');
                renameInput.removeAttribute('aria-invalid');
            };

            renameInput?.addEventListener('input', clearRenameError);

            renameForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!renameRow) return;

                const name = renameInput.value.trim().replace(/\s+/g, ' ');

                if (name.length < 2) {
                    showRenameError(`Enter a ${singular} name.`);
                    return;
                }

                if (existingNames(renameRow).includes(name.toLowerCase())) {
                    showRenameError(`That ${singular} already exists.`);
                    return;
                }

                const row = renameRow;
                const oldName = row.dataset.name;

                if (name === oldName) {
                    renameModal?.close();
                    renameRow = null;
                    return;
                }

                try {
                    const response = await fetch(updateUrlTemplate.replace('__ID__', row.dataset.rowId), {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ name }),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        showRenameError(data.errors?.name?.[0] || data.message || `Unable to rename ${singular}.`);
                        return;
                    }

                    renameModal?.close();
                    renameRow = null;
                    showToast(data.message || `${oldName} renamed to ${name}.`);
                    window.setTimeout(() => window.location.reload(), 350);
                } catch (error) {
                    showRenameError(`Unable to rename ${singular}.`);
                }
            });

            // ----- Activate / deactivate -----
            body?.addEventListener('click', (event) => {
                const renameButton = event.target.closest('[data-rename]');
                if (renameButton) {
                    renameRow = renameButton.closest('tr[data-row-id]');

                    renameInput.value = renameRow.dataset.name;
                    clearRenameError();

                    renameModal?.open(renameButton);
                    window.setTimeout(() => {
                        renameInput.focus({ preventScroll: true });
                        renameInput.select();
                    }, 30);

                    return;
                }

                const toggleButton = event.target.closest('[data-toggle-active]');
                if (toggleButton) {
                    const row = toggleButton.closest('tr[data-row-id]');

                    if (row.dataset.active === '1') {
                        deactivateRow = row;
                        deactivateName.textContent = row.dataset.name;
                        deactivateModal?.open(toggleButton);
                    } else {
                        updateCategoryActive(row, true);
                    }
                }
            });

            const updateCategoryActive = async (row, active) => {
                try {
                    const response = await fetch(updateUrlTemplate.replace('__ID__', row.dataset.rowId), {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ is_active: active }),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        showToast(data.message || `Unable to update ${singular}.`);
                        return;
                    }

                    showToast(data.message || `${row.dataset.name} ${active ? 'is active again' : 'deactivated'}.`);
                    window.setTimeout(() => window.location.reload(), 350);
                } catch (error) {
                    showToast(`Unable to update ${singular}.`);
                }
            };

            deactivateConfirm?.addEventListener('click', async () => {
                if (!deactivateRow) return;

                const row = deactivateRow;
                deactivateModal?.close();
                deactivateRow = null;
                await updateCategoryActive(row, false);
            });

            // ----- Initial paint -----
            updateCount();
            refreshIcons();
        })();
    </script>
@endpush
