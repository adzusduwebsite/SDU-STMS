@extends('layouts.staff')

@section('title', 'My Evaluations | SDU-STMS')

@section('content')
    <header class="z-20 bg-[#F4F7FE] pb-3 lg:sticky lg:top-0">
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
                        My Evaluations
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Feedback recorded for your conducted trainings. This page is read-only.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section
            aria-labelledby="conducted-trainings-heading"
            class="rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm"
        >
            <h2 id="conducted-trainings-heading" class="text-[16px] font-bold leading-tight text-[#1B2559]">
                Conducted trainings
            </h2>
            <p class="mt-1 text-[13px] leading-snug text-[#1B2559]">
                Your training records marked as Conducted, with the evaluation recorded for each.
            </p>

            <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[56rem] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-8 w-[18%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training title</th>
                            <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                            <th scope="col" class="h-8 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participants responded</th>
                            <th scope="col" class="h-8 w-[19%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Feedback summary</th>
                            <th scope="col" class="h-8 w-[19%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Per-role feedback</th>
                            <th scope="col" class="h-8 w-[15%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Overall rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($evaluations ?? [] as $evaluation)
                            <tr class="border-t border-slate-100">
                                <td class="px-3 py-3.5 align-top text-[12px] font-semibold leading-snug text-[#1B2559]">
                                    {{ $evaluation['title'] }}
                                    <span class="mt-1 block text-[10px] font-normal text-slate-500">{{ $evaluation['office'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 align-top text-[11px] text-slate-600">{{ $evaluation['date'] }}</td>
                                <td class="px-3 py-3.5 align-top text-[11px] text-slate-600">
                                    @if ($evaluation['participants'] !== '')
                                        {{ $evaluation['participants'] }}
                                    @else
                                        <span class="text-slate-400">No feedback recorded yet</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5 align-top text-[11px] leading-snug text-slate-600">{{ $evaluation['feedback'] ?: '—' }}</td>
                                <td class="px-3 py-3.5 align-top text-[11px] leading-snug text-slate-600">{{ $evaluation['role_feedback'] ?: '—' }}</td>
                                <td class="px-3 py-3.5 align-top text-[11px] font-bold text-[#B45309]">
                                    @if ($evaluation['rating'])
                                        {{ $evaluation['rating'] }} / 4 — {{ $evaluation['rating_label'] }}
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-3.5 text-[11px] text-slate-500">
                                    No conducted trainings yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection