@extends('layouts.staff')

@section('title', 'My Competencies | SDU-STMS')

@section('content')
    <header class="z-20 bg-[#F4F7FE] pb-3 lg:sticky lg:top-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex min-w-0 flex-1 items-start gap-3 pr-14 sm:pr-0">
                <button type="button" id="sidebarToggle" class="rounded-lg p-2 text-[#1B2559] transition-colors hover:bg-white lg:hidden" aria-label="Toggle navigation">
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">My Competencies &amp; Knowledge</h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Your mapped competencies and knowledge areas, with the trainings that used each (view only).
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section aria-labelledby="competencies-heading" class="rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
            <h2 id="competencies-heading" class="text-[16px] font-bold leading-tight text-[#1B2559]">My Competencies &amp; Knowledge</h2>
            <p class="mt-1 text-[13px] leading-snug text-[#1B2559]">
                Competencies and knowledge areas mapped to your staff record, built from your training tags.
            </p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <section aria-labelledby="competency-tags-heading">
                    <h3 id="competency-tags-heading" class="text-[12px] font-bold text-[#1B2559]">Competencies</h3>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse ($competencyTags ?? [] as $tag)
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#10B981] px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">{{ $tag }}</span>
                        @empty
                            <p class="text-[11px] text-slate-400">No competency tags yet.</p>
                        @endforelse
                    </div>
                </section>
                <section aria-labelledby="knowledge-areas-heading">
                    <h3 id="knowledge-areas-heading" class="text-[12px] font-bold text-[#1B2559]">Knowledge areas</h3>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse ($knowledgeTags ?? [] as $tag)
                            <span class="inline-flex items-center gap-1 rounded-full bg-[#4318FF] px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">{{ $tag }}</span>
                        @empty
                            <p class="text-[11px] text-slate-400">No knowledge-area tags yet.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            @if (! empty($competencies))
                <div class="mt-5 grid grid-cols-1 gap-3 xl:grid-cols-2 2xl:grid-cols-3">
                    @foreach ($competencies as $competency)
                        <article class="flex flex-col rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <h3 class="text-[15px] font-bold leading-tight text-[#1B2559]">{{ $competency['name'] }}</h3>
                                    <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.08em] text-slate-400">{{ $competency['group'] }}</p>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide ring-1 ring-inset {{ $competency['type'] === 'knowledge' ? 'bg-[#E0E7FF] text-[#3730A3] ring-[#6366F1]/20' : 'bg-[#EDE9FE] text-[#6D28D9] ring-[#8B5CF6]/20' }}">
                                    <i data-lucide="{{ $competency['type'] === 'knowledge' ? 'book-open' : 'award' }}" class="h-3 w-3" aria-hidden="true"></i>
                                    {{ $competency['type'] === 'knowledge' ? 'Knowledge' : 'Competency' }}
                                </span>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-1.5 text-[10px] font-semibold">
                                <span class="rounded-md bg-[#ECFDF5] px-2 py-0.5 text-[#047857]">Attended <span class="font-bold">{{ $competency['attended'] }}</span></span>
                                <span class="rounded-md bg-[#EEF2FF] px-2 py-0.5 text-[#1A237E]">Conducted <span class="font-bold">{{ $competency['conducted'] }}</span></span>
                                <span class="rounded-md bg-[#F1F5F9] px-2 py-0.5 text-[#334155]">Sessions <span class="font-bold">{{ $competency['sessions'] }}</span></span>
                            </div>
                            <p class="mt-2 text-[11px] text-slate-500">
                                Latest session: <span class="font-semibold text-[#1B2559]">{{ $competency['latest'] }}</span>
                            </p>
                            <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
                                <table class="w-full min-w-[400px] border-collapse text-left">
                                    <thead class="bg-[#F8FAFC]">
                                        <tr>
                                            <th class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Training</th>
                                            <th class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Date</th>
                                            <th class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Role</th>
                                            <th class="h-7 px-2.5 text-[9px] font-bold uppercase tracking-wider text-slate-500">Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($competency['trainings'] as $training)
                                            <tr class="border-t border-slate-100">
                                                <td class="px-2.5 py-2 text-[10px] font-semibold leading-snug text-[#1B2559]">{{ $training['title'] }}</td>
                                                <td class="whitespace-nowrap px-2.5 py-2 text-[10px] text-slate-500">{{ $training['date'] }}</td>
                                                <td class="px-2.5 py-2 text-[10px] text-slate-500">{{ $training['role'] }}</td>
                                                <td class="px-2.5 py-2 text-[10px] text-slate-500">{{ $training['record_type'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-4 col-span-full rounded-xl border border-dashed border-slate-200 bg-[#FAFBFF] px-5 py-10 text-center">
                    <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]" aria-hidden="true">
                        <i data-lucide="target" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-3 text-[14px] font-bold text-[#1B2559]">No competencies or knowledge areas yet</h3>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        Add training records with competency or knowledge tags to populate this page.
                    </p>
                </div>
            @endif
        </section>
    </main>
@endsection
