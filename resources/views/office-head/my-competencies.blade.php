@extends('layouts.office-head')

@section('title', 'My Competencies | SDU-STMS')

@push('styles')
    <style>
        .competency-card {
            transition: box-shadow 180ms ease, border-color 180ms ease;
        }

        .competency-card:hover {
            border-color: #C7D2FE;
            box-shadow: 0 10px 24px -16px rgba(26, 35, 126, 0.45);
        }

        [data-competency-toggle] .chevron {
            transition: transform 180ms ease;
        }

        [data-competency-toggle][aria-expanded="true"] .chevron {
            transform: rotate(90deg);
        }

        @media (prefers-reduced-motion: reduce) {
            .competency-card,
            [data-competency-toggle] .chevron {
                transition: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        if (false) {
        $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));

        // Single sample competency so the layout can be previewed.
        $competencies = [
            [
                'name' => 'Leadership',
                'group' => 'Governance',
                'type' => 'competency',
                'attended' => 1,
                'conducted' => 0,
                'sessions' => 1,
                'latest' => 'Jul 10, 2024',
                'progress' => 100,
                'trainings' => [
                    [
                        'title' => 'Leadership for Multi-Center Teams',
                        'date' => 'Jul 10, 2024',
                        'role' => 'Participant',
                        'record_type' => 'Attended',
                    ],
                ],
            ],
        ];

        $typeStyles = static fn (string $type): array => $type === 'knowledge'
            ? [
                'badge' => 'bg-[#E0E7FF] text-[#3730A3] ring-[#6366F1]/20',
                'icon' => 'book-open',
                'label' => 'Knowledge',
                'accent' => 'from-[#6366F1] to-[#818CF8]',
            ]
            : [
                'badge' => 'bg-[#EDE9FE] text-[#6D28D9] ring-[#8B5CF6]/20',
                'icon' => 'award',
                'label' => 'Competency',
                'accent' => 'from-[#10B981] to-[#34D399]',
            ];
        }
        $typeStyles = $typeStyles ?? static fn (string $type): array => $type === 'knowledge'
            ? ['badge' => 'bg-[#E0E7FF] text-[#3730A3] ring-[#6366F1]/20', 'icon' => 'book-open', 'label' => 'Knowledge', 'accent' => 'from-[#6366F1] to-[#818CF8]']
            : ['badge' => 'bg-[#EDE9FE] text-[#6D28D9] ring-[#8B5CF6]/20', 'icon' => 'award', 'label' => 'Competency', 'accent' => 'from-[#10B981] to-[#34D399]'];
    @endphp

    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        My Competencies &amp; Knowledge
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Your mapped competencies and knowledge areas, with the trainings that used each (view only).
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section
            aria-labelledby="competencies-heading"
            class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
        >
            <div class="min-w-0">
                <h2 id="competencies-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                    My Competencies &amp; Knowledge
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-500">
                    Competencies and knowledge areas mapped to your {{ $officeCode }} office-head record, built from your training tags.
                </p>
            </div>

            <!-- Tag summary -->
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <section aria-labelledby="competency-tags-heading">
                    <h3 id="competency-tags-heading" class="text-[12px] font-bold text-[#1B2559]">
                        Competencies
                    </h3>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse ($competencyTags ?? [] as $tag)
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#10B981] px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                                <i data-lucide="award" class="h-3 w-3" aria-hidden="true"></i>
                                {{ $tag }}
                            </span>
                        @empty
                            <p class="flex items-center gap-1.5 text-[11px] text-slate-400">
                                <i data-lucide="info" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                No competency tags yet.
                            </p>
                        @endforelse
                    </div>
                </section>

                <section aria-labelledby="knowledge-areas-heading">
                    <h3 id="knowledge-areas-heading" class="text-[12px] font-bold text-[#1B2559]">
                        Knowledge areas
                    </h3>
                    @forelse ($knowledgeTags ?? [] as $tag)
                        <span class="mr-2 mt-2 inline-flex items-center gap-1 rounded-full bg-[#4318FF] px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                            <i data-lucide="book-open" class="h-3 w-3" aria-hidden="true"></i>
                            {{ $tag }}
                        </span>
                    @empty
                        <p class="mt-2 flex items-center gap-1.5 text-[11px] text-slate-400">
                            <i data-lucide="info" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            No knowledge-area tags yet.
                        </p>
                    @endforelse
                </section>
            </div>

            <!-- Competency cards -->
            <div class="mt-5 grid grid-cols-1 gap-3 xl:grid-cols-2 2xl:grid-cols-3">
                @foreach ($competencies as $competency)
                    @php($styles = $typeStyles($competency['type']))
                    <article class="competency-card flex flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="text-[15px] font-bold leading-tight text-[#1B2559]">
                                    {{ $competency['name'] }}
                                </h3>
                                <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.08em] text-slate-400">
                                    {{ $competency['group'] }}
                                </p>
                            </div>

                            <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide ring-1 ring-inset {{ $styles['badge'] }}">
                                <i data-lucide="{{ $styles['icon'] }}" class="h-3 w-3" aria-hidden="true"></i>
                                {{ $styles['label'] }}
                            </span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1 rounded-md bg-[#ECFDF5] px-2 py-0.5 text-[10px] font-semibold text-[#047857]">
                                Attended
                                <span class="font-bold">{{ $competency['attended'] }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-md bg-[#EEF2FF] px-2 py-0.5 text-[10px] font-semibold text-[#1A237E]">
                                Conducted
                                <span class="font-bold">{{ $competency['conducted'] }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1 rounded-md bg-[#F1F5F9] px-2 py-0.5 text-[10px] font-semibold text-[#334155]">
                                Sessions
                                <span class="font-bold">{{ $competency['sessions'] }}</span>
                            </span>
                        </div>

                        <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div
                                class="h-full rounded-full bg-gradient-to-r {{ $styles['accent'] }}"
                                style="width: {{ $competency['progress'] }}%"
                                role="progressbar"
                                aria-valuenow="{{ $competency['progress'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                aria-label="{{ $competency['name'] }} training coverage"
                            ></div>
                        </div>

                        <p class="mt-2 text-[11px] leading-snug text-slate-500">
                            Latest session:
                            <span class="font-semibold text-[#1B2559]">{{ $competency['latest'] }}</span>
                        </p>

                        <button
                            type="button"
                            data-competency-toggle
                            aria-expanded="true"
                            aria-controls="competency-details-{{ $loop->index }}"
                            class="mt-2 inline-flex w-fit items-center gap-1 rounded-md text-[11px] font-bold text-[#4318FF]
                                   transition hover:text-[#3510D6] focus:outline-none focus-visible:ring-2
                                   focus-visible:ring-[#4318FF]/30"
                        >
                            <i data-lucide="chevron-right" class="chevron h-3.5 w-3.5" aria-hidden="true"></i>
                            <span data-toggle-label>
                                Hide {{ count($competency['trainings']) }} {{ \Illuminate\Support\Str::plural('training', count($competency['trainings'])) }}
                            </span>
                        </button>

                        <div id="competency-details-{{ $loop->index }}" data-competency-details class="mt-2">
                            <div class="overflow-x-auto rounded-lg border border-slate-200">
                                <table class="w-full min-w-[400px] border-collapse text-left">
                                    <thead class="bg-[#F8FAFC]">
                                        <tr>
                                            <th scope="col" class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Training</th>
                                            <th scope="col" class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Date</th>
                                            <th scope="col" class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Role</th>
                                            <th scope="col" class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Record type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($competency['trainings'] as $training)
                                            <tr class="border-t border-slate-100">
                                                <td class="px-2.5 py-2 text-[11px] font-semibold leading-[15px] text-[#1B2559]">
                                                    {{ $training['title'] }}
                                                </td>
                                                <td class="whitespace-nowrap px-2.5 py-2 text-[11px] leading-[15px] text-slate-500">
                                                    {{ $training['date'] }}
                                                </td>
                                                <td class="px-2.5 py-2 text-[11px] leading-[15px] text-slate-500">
                                                    {{ $training['role'] }}
                                                </td>
                                                <td class="px-2.5 py-2">
                                                    <span class="inline-flex items-center rounded-full bg-[#ECFDF5] px-2 py-0.5 text-[9px] font-bold text-[#047857] ring-1 ring-inset ring-[#10B981]/20">
                                                        {{ $training['record_type'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-competency-toggle]').forEach((button) => {
                const details = document.getElementById(button.getAttribute('aria-controls'));
                const label = button.querySelector('[data-toggle-label]');
                const countText = label ? label.textContent.trim().replace(/^(Hide|View)\s+/i, '') : '';

                button.addEventListener('click', () => {
                    const expanded = button.getAttribute('aria-expanded') === 'true';

                    button.setAttribute('aria-expanded', expanded ? 'false' : 'true');

                    if (details) {
                        details.classList.toggle('hidden', expanded);
                    }

                    if (label) {
                        label.textContent = `${expanded ? 'View' : 'Hide'} ${countText}`;
                    }
                });
            });
        });
    </script>
@endpush
