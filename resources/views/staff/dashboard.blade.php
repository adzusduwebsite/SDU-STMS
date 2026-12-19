@extends('layouts.staff')

@section('title', 'Staff Dashboard | SDU-STMS')

@push('styles')
    @vite('resources/css/staff/dashboard.css')
@endpush

@section('content')
    @php
        if (false) {
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $primaryStats = [
            ['prefix' => 'Upcoming', 'label' => 'Trainings', 'icon' => 'clipboard-list', 'color' => '#06B6D4'],
            ['prefix' => 'Incoming', 'label' => 'Trainings', 'icon' => 'layout-grid', 'color' => '#F59E0B'],
            ['prefix' => 'View', 'label' => 'My Competencies', 'icon' => 'users', 'color' => '#10B981', 'url' => route('staff.my-competencies')],
            ['prefix' => 'Record Type', 'label' => 'Attended', 'icon' => 'clipboard-list', 'color' => '#3B82F6'],
            ['prefix' => 'Record Type', 'label' => 'Conducted', 'icon' => 'clipboard-list', 'color' => '#6366F1'],
        ];

        /*
        | Each event card opens a frontend-only modal. `modal` is the modal key
        | and `modal_title` is its heading. When the backend is wired up, pass
        | the role's events (event, venue, date, action) to the modal.
        */
        $secondaryStats = [
            [
                'prefix' => 'Participating',
                'label' => 'Events',
                'icon' => 'clipboard-list',
                'color' => '#3B82F6',
                'modal' => 'participant',
                'modal_title' => 'Participant Events',
            ],
            [
                'prefix' => 'Facilitating',
                'label' => 'Events',
                'icon' => 'file-text',
                'color' => '#F59E0B',
                'modal' => 'facilitating',
                'modal_title' => 'Facilitating Events',
            ],
            [
                'prefix' => 'Organizing',
                'label' => 'Events',
                'icon' => 'layout-grid',
                'color' => '#06B6D4',
                'modal' => 'organizing',
                'modal_title' => 'Organizing Events',
            ],
            [
                'prefix' => 'Speaking',
                'label' => 'Events',
                'icon' => 'users',
                'color' => '#6366F1',
                'modal' => 'speaking',
                'modal_title' => 'Speaking Events',
            ],
        ];

        $breakdownLegend = [
            ['label' => 'Participant', 'color' => '#3B82F6'],
            ['label' => 'Facilitator', 'color' => '#10B981'],
            ['label' => 'Organizer', 'color' => '#F59E0B'],
            ['label' => 'Speaker', 'color' => '#8B5CF6'],
        ];

        // Frontend preview data: one coverage row and one alert, matching the Office Head cards.
        $coverage = [
            ['name' => 'Environmental Stewardship', 'covered' => 1, 'total' => 1, 'color' => '#3B82F6'],
        ];

        foreach ($coverage as &$coverageRow) {
            $coverageRow['percent'] = (int) round($coverageRow['covered'] / max(1, $coverageRow['total']) * 100);
        }
        unset($coverageRow);

        $alerts = [
            [
                'level' => 'warning',
                'icon' => 'book-open',
                'title' => 'Training category gap',
                'text' => 'Cultural Heritage & Arts has no completed training recorded for you this school year.',
            ],
        ];

        /*
        | Frontend-only event rows per role. Each entry supports:
        |   title    (required) event name
        |   category (optional) small subtitle under the title
        |   venue
        |   date
        |   url      (optional) defaults to the My Trainings page
        | Empty arrays keep the "No events found for this role" state. Fill
        | these in when the real event data is available.
        */
        $modalEvents = [
            'participant' => [],
            'facilitating' => [],
            'organizing' => [],
            'speaking' => [],
        ];
        }
    @endphp

            <!-- Header -->
            <header class="z-20 bg-[#F4F7FE] pb-0 lg:sticky lg:top-0">
                <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">

                    <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1 sm:pr-0">
                        <x-staff-sidebar toggle-only />

                        <div class="min-w-0">
                            <h1
                                id="welcomeHeading"
                                data-authenticated-name="{{ auth()->user()?->name ?? '' }}"
                                class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]"
                            >
                                Welcome, {{ auth()->user()?->name ?? 'Staff Member' }}!
                            </h1>
                            <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                                Your training dashboard — track your roles, upcoming events, and engagement.
                            </p>
                        </div>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-2 sm:mr-11">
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

            <!-- Dashboard content -->
            <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">

                <!-- Primary statistics -->
                <section aria-labelledby="primary-stats-heading">
                    <h2 id="primary-stats-heading" class="sr-only">Training overview</h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                        @foreach ($primaryStats as $stat)
                            @php
                                $cardUrl = $stat['url'] ?? null;
                                $cardTag = $cardUrl ? 'a' : 'article';
                            @endphp

                            <{{ $cardTag }}
                                @if ($cardUrl)
                                    href="{{ $cardUrl }}"
                                    aria-label="View My Competencies"
                                @endif
                                @class([
                                    'flex min-w-0 items-center justify-between gap-3.5 rounded-xl border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm',
                                    'event-card cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30' => $cardUrl,
                                ])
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
                                    </div>
                                </div>

                                <p
                                    class="shrink-0 text-[30px] font-bold leading-none"
                                    style="color: {{ $stat['color'] }}"
                                    title="Total records"
                                >
                                    {{ $stat['count'] ?? 0 }}
                                </p>
                            </{{ $cardTag }}>
                        @endforeach
                    </div>
                </section>

                <!-- Secondary statistics -->
                <section class="mt-6" aria-labelledby="secondary-stats-heading">
                    <h2 id="secondary-stats-heading" class="sr-only">Event participation overview</h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($secondaryStats as $stat)
                            <article
                                role="button"
                                tabindex="0"
                                data-event-modal="eventModal-{{ $stat['modal'] }}"
                                aria-haspopup="dialog"
                                aria-controls="eventModal-{{ $stat['modal'] }}"
                                aria-label="Open {{ $stat['modal_title'] }}"
                                class="event-card flex min-w-0 cursor-pointer items-center justify-between gap-3.5 rounded-xl
                                       border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm
                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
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
                                    </div>
                                </div>

                                <p
                                    class="shrink-0 text-[30px] font-bold leading-none"
                                    style="color: {{ $stat['color'] }}"
                                    title="Total events"
                                >
                                    {{ $stat['count'] ?? 0 }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <!-- Training Breakdown and Needs Attention -->
                <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2" aria-label="Training insights">

                    <!-- Training Breakdown -->
                    <article class="rounded-xl border-[4px] border-[#1A237E] bg-white px-5 pb-8 pt-4 shadow-sm">
                        <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Training Breakdown
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Your training engagement by role, category, and period.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-x-3 gap-y-2">
                            <label for="breakdownCategory" class="text-xs font-bold text-[#1B2559]">
                                Category:
                            </label>

                            <div class="relative">
                                <select
                                    id="breakdownCategory"
                                    class="h-[30px] w-[200px] appearance-none rounded border border-slate-300 bg-white
                                           pl-2 pr-7 text-xs text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="">All Categories</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>

                            <label for="breakdownPeriod" class="ml-2 text-xs font-bold text-[#1B2559]">
                                Period:
                            </label>

                            <div class="relative">
                                <select
                                    id="breakdownPeriod"
                                    class="h-[30px] w-[114px] appearance-none rounded border border-slate-300 bg-white
                                           pl-2 pr-7 text-xs text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="full-year">Full Year</option>
                                    <option value="first-semester">1st Half</option>
                                    <option value="second-semester">2nd Half</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>
                        </div>

                        <div class="mt-3 h-5 w-full rounded-full bg-[#F59E0B]" aria-hidden="true"></div>

                        <div class="mt-3.5 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                            @foreach ($breakdownLegend as $item)
                                <div class="flex min-w-0 items-center gap-2 text-xs font-semibold text-[#1B2559]">
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style="background-color: {{ $item['color'] }}"
                                    ></span>
                                    <span class="truncate">
                                        <span class="font-bold">{{ $item['label'] }}:</span> {{ $item['count'] ?? 0 }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <!-- Needs Attention -->
                    <article class="flex flex-col rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-sm">
                        <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Needs Attention
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Items that need your follow-up.
                        </p>

                        {{-- Matches the Office Head card; staff alerts stay personal. --}}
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

                <!-- Training Category Coverage -->
                <section class="mt-6" aria-labelledby="coverage-heading">
                    <article class="rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                        <h2 id="coverage-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Training Category Coverage
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Your competency areas and coverage.
                        </p>

                        <div class="dashboard-scroll mt-4 max-h-[320px] space-y-2 overflow-y-auto pr-1">
                            @foreach ($coverage as $row)
                                <div class="rounded-lg border border-slate-100 border-l-4 border-l-[#1A237E] bg-[#FAFBFF] px-3 py-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-[13px] font-bold text-[#1B2559]">{{ $row['name'] }}</p>
                                        <p class="text-[12px] font-bold" style="color: {{ $row['color'] }}">
                                            {{ $row['covered'] }}/{{ $row['total'] }} {{ $row['total'] === 1 ? 'training' : 'trainings' }} ({{ $row['percent'] }}%)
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

    <!--
        Event modals (frontend-only).
        Each secondary stat card opens its role's modal. Rows come from
        $modalEvents; each row's View More links to the My Trainings page.
        An empty role shows the "No events found for this role" state.
    -->
    @foreach ($secondaryStats as $stat)
        <div
            id="eventModal-{{ $stat['modal'] }}"
            data-modal
            class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        >
            <div class="flex min-h-full items-center justify-center">
                <div
                    class="modal-panel w-full max-w-[720px] rounded-xl border-[4px] border-[#1A237E] bg-white shadow-2xl focus:outline-none"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="eventModalTitle-{{ $stat['modal'] }}"
                    tabindex="-1"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <h2
                                id="eventModalTitle-{{ $stat['modal'] }}"
                                class="text-[21px] font-bold text-black"
                            >
                                {{ $stat['modal_title'] }}
                            </h2>

                            <button
                                type="button"
                                data-modal-close
                                class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg
                                       text-[#1B2559] transition hover:bg-slate-100 focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                                aria-label="Close {{ $stat['modal_title'] }}"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>

                        <div class="mt-4 overflow-x-auto rounded-lg border border-[#F4F7FE]">
                            <table class="w-full">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Event</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($modalEvents[$stat['modal']] ?? [] as $event)
                                        <tr class="border-t border-[#F4F7FE]">
                                            <td class="px-3 py-3">
                                                <p class="text-[13px] font-bold leading-[1.125rem] text-[#1B2559]">
                                                    {{ $event['title'] }}
                                                </p>

                                                @if (! empty($event['category']))
                                                    <p class="text-[11px] leading-[16px] text-slate-500">
                                                        {{ $event['category'] }}
                                                    </p>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                {{ $event['venue'] }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                {{ $event['date'] }}
                                            </td>
                                            <td class="px-3 py-3">
                                                <a
                                                    href="{{ $event['url'] ?? route('staff.my-trainings') }}"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded
                                                           bg-[#4318FF] px-3.5 py-1.5 text-[11px] font-bold leading-none
                                                           text-white shadow-sm transition hover:bg-[#3510D6]
                                                           focus:outline-none focus-visible:ring-2
                                                           focus-visible:ring-[#4318FF]/40"
                                                >
                                                    View More
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-3.5 text-center text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                No events found for this role
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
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

            const modalCards = [...document.querySelectorAll('[data-event-modal]')];
            const modals = [...document.querySelectorAll('[data-modal]')];
            let activeModal = null;
            let modalTrigger = null;

            const openModal = (modal, trigger) => {
                if (!modal) {
                    return;
                }

                if (activeModal && activeModal !== modal) {
                    closeModal(activeModal);
                }

                modalTrigger = trigger || document.activeElement;
                activeModal = modal;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                const focusTarget = modal.querySelector('[role="dialog"]') || modal;
                focusTarget.focus();
            };

            const closeModal = (modal) => {
                if (!modal) {
                    return;
                }

                modal.classList.add('hidden');

                if (activeModal === modal) {
                    activeModal = null;
                    document.body.classList.remove('overflow-hidden');

                    if (modalTrigger && document.contains(modalTrigger)) {
                        modalTrigger.focus();
                    }

                    modalTrigger = null;
                }
            };

            // Event cards open their matching modal (mouse + keyboard).
            modalCards.forEach((card) => {
                const modal = document.getElementById(card.dataset.eventModal);

                if (!modal) {
                    return;
                }

                const open = () => openModal(modal, card);

                card.addEventListener('click', open);
                card.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        open();
                    }
                });
            });

            modals.forEach((modal) => {
                const panel = modal.querySelector('[role="dialog"]');

                // Close button.
                modal.querySelectorAll('[data-modal-close]').forEach((element) => {
                    element.addEventListener('click', () => closeModal(modal));
                });

                // Backdrop click (anywhere outside the white panel).
                modal.addEventListener('click', (event) => {
                    if (panel && !panel.contains(event.target)) {
                        closeModal(modal);
                    }
                });

                // Keep Tab focus inside the open dialog.
                modal.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab') {
                        return;
                    }

                    const focusable = [...modal.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                    )].filter((element) => element.getClientRects().length > 0);

                    if (focusable.length === 0) {
                        return;
                    }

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
            });

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && activeModal) {
                    closeModal(activeModal);
                }
            });
        });
    </script>
@endpush
