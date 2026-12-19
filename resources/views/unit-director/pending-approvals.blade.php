@extends('layouts.unit-director')

@php
    if (false) {
    $officeColors = [
        'ACCA' => '#F59E0B',
        'ACES' => '#10B981',
        'ACLG' => '#EF4444',
        'APC' => '#06B6D4',
        'CCES' => '#8B5CF6',
        'ALTEC' => '#F97316',
    ];

    $officeOptions = ['ACCA', 'ACES', 'ACLG', 'APC', 'CCES', 'ALTEC'];

    // Frontend preview data only. Names match the Director dashboard where possible.
    $pendingRequests = [
        [
            'id' => 'p1',
            'name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@adzu.edu.ph',
            'office' => 'ACCA',
            'time' => now()->subDays(2)->diffForHumans(),
        ],
    ];

    $approvedAccounts = [
        ['id' => 'a1', 'name' => 'Carlos Miguel V. Tingson', 'office' => 'ACCA', 'date' => 'May 01, 2026', 'trainings' => 6],
    ];

    $rejectedAccounts = [
        [
            'id' => 'r1',
            'name' => 'Marco D. Salazar',
            'email' => 'marco.salazar@adzu.edu.ph',
            'office' => 'ACLG',
            'date' => 'Apr 28, 2026',
            'reason' => 'Duplicate registration',
        ],
    ];

    $trainingOptions = [
        'Disaster Risk Reduction Orientation',
        'Data Privacy and Records Handling',
        'Leadership and Governance Workshop',
        'Environmental Stewardship Seminar',
        'Digital Competency Training',
        'Stakeholder Engagement Simulation',
    ];

    $trainingRoles = ['Participant', 'Facilitator', 'Organizer', 'Speaker', 'Documenter'];

    $rejectionReasons = [
        'Duplicate registration',
        'Invalid or unofficial email address',
        'Not authorized for the requested office',
        'Incomplete account information',
        'Other',
    ];

    $pendingCount = count($pendingRequests);
    }
@endphp

@section('title', 'Account Management | SDU-STMS')

@push('styles')
    <style>
        .accounts-scroll {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f1f3f9;
        }

        .accounts-scroll::-webkit-scrollbar {
            width: 8px;
        }

        .accounts-scroll::-webkit-scrollbar-track {
            border-radius: 9999px;
            background: #f1f3f9;
        }

        .accounts-scroll::-webkit-scrollbar-thumb {
            border-radius: 9999px;
            background: #9ca3af;
        }

        @media (prefers-reduced-motion: reduce) {
            .account-row {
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
                        Account Management
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Process pending registration requests and view account history logs.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <div class="space-y-5">
            <!-- Pending approvals -->
            <section
                aria-labelledby="pendingHeading"
                class="rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
            >
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2
                                id="pendingHeading"
                                tabindex="-1"
                                class="text-[18px] font-bold leading-tight text-[#1B2559] focus:outline-none"
                            >
                                Pending Account Approvals
                            </h2>

                            <span
                                id="pendingCountBadge"
                                class="inline-flex items-center gap-1 rounded-full bg-[#FEF3C7] px-2.5 py-1 text-[10px] font-bold leading-none text-[#92400E]"
                            >
                                <i data-lucide="clock-3" class="h-3 w-3" aria-hidden="true"></i>
                                <span id="pendingCountText">{{ $pendingCount }} awaiting review</span>
                            </span>
                        </div>

                        <p class="mt-1 text-[12px] leading-snug text-slate-500">
                            Review new staff registrations and approve or reject access to the system.
                        </p>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[880px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="h-10 w-[22%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                    <th scope="col" class="h-10 w-[27%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Email</th>
                                    <th scope="col" class="h-10 w-[12%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Office</th>
                                    <th scope="col" class="h-10 w-[16%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Time</th>
                                    <th scope="col" class="h-10 w-[23%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                </tr>
                            </thead>

                            <tbody id="pendingBody">
                                @foreach ($pendingRequests as $request)
                                    <tr
                                        class="account-row border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]"
                                        data-row-id="{{ $request['id'] }}"
                                        data-office="{{ $request['office'] }}"
                                        data-name="{{ $request['name'] }}"
                                        data-email="{{ $request['email'] }}"
                                    >
                                        <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                            {{ $request['name'] }}
                                        </td>
                                        <td class="px-4 py-3.5 text-[11px] text-slate-500">
                                            {{ $request['email'] }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span
                                                class="inline-flex items-center rounded-full px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-white"
                                                style="background-color: {{ $officeColors[$request['office']] ?? '#64748B' }}"
                                            >
                                                {{ $request['office'] }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5">
                                            <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                                                <i data-lucide="clock" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                {{ $request['time'] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    data-approve
                                                    aria-label="Approve {{ $request['name'] }}"
                                                    class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#10B981] px-2.5
                                                           text-[10px] font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                                           focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                                >
                                                    <i data-lucide="check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                    Approve
                                                </button>

                                                <button
                                                    type="button"
                                                    data-reject
                                                    aria-label="Reject {{ $request['name'] }}"
                                                    class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#EF4444] px-2.5
                                                           text-[10px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none
                                                           focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                                                >
                                                    <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                    Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr id="pendingEmptyRow" class="hidden">
                                    <td colspan="5" class="px-4 py-10 text-center">
                                        <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#ECFDF5] text-[#10B981]">
                                            <i data-lucide="circle-check-big" class="h-5 w-5" aria-hidden="true"></i>
                                        </span>
                                        <p class="mt-2 text-[12px] font-bold text-[#1B2559]">You're all caught up</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">New registration requests will appear here.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- Approved accounts -->
            <section
                aria-labelledby="approvedHeading"
                class="rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6"
            >
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 id="approvedHeading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Approved Accounts History
                        </h2>
                        <p class="mt-1 text-[12px] leading-snug text-slate-500">
                            Accounts with active access and trainings completed since approval.
                        </p>
                    </div>

                    <div class="relative shrink-0">
                        <label for="approvedOfficeFilter" class="sr-only">Filter approved accounts by office</label>

                        <select
                            id="approvedOfficeFilter"
                            class="h-9 w-[165px] max-w-full appearance-none rounded-lg border border-[#1A237E] bg-white
                                   pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                   focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="all" selected>All Offices</option>
                            @foreach ($officeOptions as $office)
                                <option value="{{ $office }}">{{ $office }}</option>
                            @endforeach
                        </select>

                        <i
                            data-lucide="chevron-down"
                            class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                        ></i>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="overflow-x-auto">
                        <div class="accounts-scroll max-h-[340px] overflow-y-auto">
                            <table class="w-full min-w-[900px] border-collapse text-left">
                                <thead>
                                    <tr>
                                        <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[12%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Office</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[12%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Status</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[14%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[18%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase leading-tight tracking-wider text-[#1B2559]">Trainings (Since Approved)</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="approvedBody">
                                    @foreach ($approvedAccounts as $account)
                                        <tr
                                            class="account-row border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]"
                                            data-row-id="{{ $account['id'] }}"
                                            data-office="{{ $account['office'] }}"
                                            data-name="{{ $account['name'] }}"
                                            data-trainings="{{ $account['trainings'] }}"
                                        >
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                {{ $account['name'] }}
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <span
                                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-white"
                                                    style="background-color: {{ $officeColors[$account['office']] ?? '#64748B' }}"
                                                >
                                                    {{ $account['office'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap text-[11px] font-bold text-[#10B981]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#10B981]" aria-hidden="true"></span>
                                                    Approved
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-3.5 text-[11px] text-slate-500">
                                                {{ $account['date'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                <span data-trainings-value>{{ $account['trainings'] }}</span>
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <div class="flex flex-nowrap items-center gap-1.5">
                                                    <button
                                                        type="button"
                                                        data-assign
                                                        aria-label="Assign training to {{ $account['name'] }}"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#4318FF] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                                                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                    >
                                                        <i data-lucide="calendar-plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        Assign
                                                    </button>

                                                    <button
                                                        type="button"
                                                        data-remove
                                                        aria-label="Remove {{ $account['name'] }}"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#EF4444] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none
                                                               focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                                                    >
                                                        <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        Remove
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr id="approvedEmptyRow" class="hidden">
                                        <td colspan="6" class="px-4 py-10 text-center">
                                            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#F4F7FE] text-slate-400">
                                                <i data-lucide="inbox" class="h-5 w-5" aria-hidden="true"></i>
                                            </span>
                                            <p id="approvedEmptyText" class="mt-2 text-[12px] font-bold text-[#1B2559]">No approved accounts to show.</p>
                                            <p class="mt-0.5 text-[11px] text-slate-500">Approved registrations will appear here.</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Rejected accounts summary -->
            <section
                aria-labelledby="rejectedHeading"
                class="rounded-xl border-[3px] border-[#F87171] bg-white p-4 shadow-sm sm:p-6"
            >
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
                        <i data-lucide="user-x" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0 flex-1">
                        <h2 id="rejectedHeading" class="text-[18px] font-bold leading-tight text-[#EF4444]">
                            Rejected Accounts History
                        </h2>
                        <p class="mt-1 text-[12px] leading-snug text-slate-500">
                            <span id="rejectedCountText">{{ count($rejectedAccounts) }} {{ \Illuminate\Support\Str::plural('request', count($rejectedAccounts)) }} kept for audit</span>
                            — open to review the reasons and details.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="rejectedOpen"
                        aria-haspopup="dialog"
                        aria-controls="rejectedModal"
                        class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#4318FF] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="eye" class="h-4 w-4" aria-hidden="true"></i>
                        View
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Reject request modal -->
    <div
        id="rejectModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[500px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="rejectTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
                        <i data-lucide="user-x" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="rejectTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Reject account request
                        </h2>
                        <p class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                            <span id="rejectName" class="text-[12px] font-bold text-[#1B2559]"></span>
                            <span id="rejectOffice" class="inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wide text-white"></span>
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close reject request"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <form id="rejectForm" class="mt-5">
                    <label for="rejectReason" class="text-[11px] font-bold text-[#1B2559]">Reason</label>
                    <div class="relative mt-1.5">
                        <select
                            id="rejectReason"
                            required
                            class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9 text-[12px]
                                   text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                   focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                            <option value="" selected disabled>Select a reason</option>
                            @foreach ($rejectionReasons as $reason)
                                <option value="{{ $reason }}">{{ $reason }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                    </div>

                    <label for="rejectNotes" class="mt-3 block text-[11px] font-bold text-[#1B2559]">
                        Notes <span class="font-normal text-slate-400">(optional)</span>
                    </label>
                    <textarea
                        id="rejectNotes"
                        rows="3"
                        class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2 text-[12px]
                               text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                               focus:ring-2 focus:ring-[#1A237E]/20"
                        placeholder="Add context for the audit log..."
                    ></textarea>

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
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#EF4444] px-4
                                   text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                        >
                            <i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Reject request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Assign training modal -->
    <div
        id="assignModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[560px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="assignTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="calendar-plus" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="assignTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Assign Training
                        </h2>
                        <p class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                            <span id="assignName" class="text-[12px] font-bold text-[#1B2559]"></span>
                            <span id="assignOffice" class="inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wide text-white"></span>
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close assign training"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <form id="assignForm" class="mt-5">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="assignTraining" class="text-[11px] font-bold text-[#1B2559]">Training / Event</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignTraining"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingOptions as $training)
                                        <option value="{{ $training }}">{{ $training }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div>
                            <label for="assignDate" class="text-[11px] font-bold text-[#1B2559]">Date</label>
                            <input
                                type="date"
                                id="assignDate"
                                required
                                class="mt-1.5 h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                        </div>

                        <div>
                            <label for="assignRole" class="text-[11px] font-bold text-[#1B2559]">Role</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignRole"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingRoles as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="assignNotes" class="text-[11px] font-bold text-[#1B2559]">
                                Notes <span class="font-normal text-slate-400">(optional)</span>
                            </label>
                            <textarea
                                id="assignNotes"
                                rows="3"
                                class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                                placeholder="Add a short note for this assignment..."
                            ></textarea>
                        </div>
                    </div>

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
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-4
                                   text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="calendar-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Assign Training
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Remove account modal -->
    <div
        id="removeModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[440px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="removeTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
                        <i data-lucide="trash-2" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="removeTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Remove account?
                        </h2>
                        <p class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                            <span id="removeName" class="text-[12px] font-bold text-[#1B2559]"></span>
                            <span id="removeOffice" class="inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wide text-white"></span>
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close remove account"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <p class="mt-4 text-[12px] leading-relaxed text-slate-600">
                    This will revoke the account's access and remove it from the approved accounts history.
                    Training records already on file are unaffected.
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

                    <button
                        type="button"
                        id="removeConfirm"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#EF4444] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                    >
                        <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Remove account
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejected history modal -->
    <div
        id="rejectedModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[680px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="rejectedTitle"
                tabindex="-1"
            >
                <div class="flex items-start gap-3 pr-10">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
                        <i data-lucide="user-x" class="h-5 w-5" aria-hidden="true"></i>
                    </span>

                    <div class="min-w-0">
                        <h2 id="rejectedTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                            Rejected Accounts History
                        </h2>
                        <p class="mt-1 text-[12px] leading-snug text-slate-500">
                            Rejected requests are kept for audit and reference.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-[#F4F7FE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close rejected accounts history"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <ul id="rejectedList" class="accounts-scroll mt-5 max-h-[360px] space-y-2 overflow-y-auto pr-1">
                    @foreach ($rejectedAccounts as $rejected)
                        <li class="flex items-start gap-3 rounded-lg border border-slate-200 px-3 py-3" data-rejected-id="{{ $rejected['id'] }}">
                            <span
                                aria-hidden="true"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[11px] font-bold text-[#B91C1C]"
                            >
                                {{ collect(explode(' ', $rejected['name']))->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-[12px] font-bold text-[#1B2559]">{{ $rejected['name'] }}</p>
                                    <span
                                        class="inline-flex items-center rounded-full px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wide text-white"
                                        style="background-color: {{ $officeColors[$rejected['office']] ?? '#64748B' }}"
                                    >
                                        {{ $rejected['office'] }}
                                    </span>
                                </div>
                                <p class="mt-0.5 break-all text-[11px] text-slate-500">{{ $rejected['email'] }}</p>
                                <p class="mt-1 inline-flex items-center gap-1 text-[10px] font-semibold text-[#B91C1C]">
                                    <i data-lucide="circle-alert" class="h-3 w-3" aria-hidden="true"></i>
                                    {{ $rejected['reason'] }}
                                </p>
                            </div>

                            <span class="shrink-0 whitespace-nowrap text-[10px] font-semibold text-slate-400">
                                {{ $rejected['date'] }}
                            </span>
                        </li>
                    @endforeach

                    <li id="rejectedEmptyItem" class="hidden rounded-lg border border-dashed border-slate-300 px-4 py-8 text-center text-[11px] text-slate-500">
                        No rejected requests on file.
                    </li>
                </ul>

                <div class="mt-5 flex justify-end">
                    <button
                        type="button"
                        data-modal-close
                        class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback toast -->
    <div
        id="accountToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[340px] rounded-lg border border-[#10B981]
               bg-white px-4 py-3 text-[12px] font-bold text-[#1B2559] shadow-xl"
    ></div>
@endsection

@push('scripts')
    <script>
        (() => {
            const pending = @json($pendingRequests);
            const approved = @json($approvedAccounts);
            const rejected = @json($rejectedAccounts);
            const officeColors = @json($officeColors);
            const csrfToken = @json(csrf_token());
            const approveUrlTemplate = @json(route('unit-director.accounts.approve', ['account' => '__ID__']));
            const rejectUrlTemplate = @json(route('unit-director.accounts.reject', ['account' => '__ID__']));
            const assignUrlTemplate = @json(route('unit-director.accounts.assign', ['account' => '__ID__']));
            const removeUrlTemplate = @json(route('unit-director.accounts.remove', ['account' => '__ID__']));

            const pendingBody = document.getElementById('pendingBody');
            const approvedBody = document.getElementById('approvedBody');
            const rejectedList = document.getElementById('rejectedList');
            const pendingEmptyRow = document.getElementById('pendingEmptyRow');
            const approvedEmptyRow = document.getElementById('approvedEmptyRow');
            const approvedEmptyText = document.getElementById('approvedEmptyText');
            const rejectedEmptyItem = document.getElementById('rejectedEmptyItem');
            const pendingCountText = document.getElementById('pendingCountText');
            const rejectedCountText = document.getElementById('rejectedCountText');
            const pendingHeading = document.getElementById('pendingHeading');
            const officeFilter = document.getElementById('approvedOfficeFilter');
            const toast = document.getElementById('accountToast');

            let toastTimer = null;
            let rejectRow = null;
            let assignRow = null;
            let removeRow = null;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const initials = (name) => name
                .split(/\s+/)
                .filter(Boolean)
                .slice(0, 2)
                .map((part) => part[0])
                .join('')
                .toUpperCase();

            const formatDate = (date = new Date()) => date.toLocaleDateString('en-US', {
                month: 'short',
                day: '2-digit',
                year: 'numeric',
            });

            const officeColor = (code) => officeColors[code] || '#64748B';

            const officePill = (code) => `
                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wide text-white"
                      style="background-color: ${officeColor(code)}">${escapeHtml(code)}</span>
            `;

            const setOfficePill = (element, code) => {
                if (!element) return;

                element.textContent = code;
                element.style.backgroundColor = officeColor(code);
            };

            const showToast = (message) => {
                if (!toast) return;

                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3400);
            };

            const refreshIcons = () => window.lucide?.createIcons?.();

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

            const rejectModal = setupModal(document.getElementById('rejectModal'));
            const assignModal = setupModal(document.getElementById('assignModal'));
            const removeModal = setupModal(document.getElementById('removeModal'));
            const rejectedModal = setupModal(document.getElementById('rejectedModal'));

            // ----- Pending approvals -----
            const updatePendingState = () => {
                const rows = pendingBody.querySelectorAll('tr[data-row-id]');
                const count = rows.length;

                pendingCountText.textContent = count === 0 ? 'All caught up' : `${count} awaiting review`;
                pendingEmptyRow.classList.toggle('hidden', count !== 0);
            };

            const focusNextPending = () => {
                const next = pendingBody.querySelector('tr[data-row-id] [data-approve]');
                (next || pendingHeading).focus({ preventScroll: true });
            };

            const approveRequest = async (row) => {
                if (!row) return;
                const name = row.dataset.name;
                const office = row.dataset.office;

                try {
                    const response = await fetch(approveUrlTemplate.replace('__ID__', row.dataset.rowId), {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to approve account.');
                        return;
                    }

                    const approvedRecord = data.account ?? {
                        id: row.dataset.rowId,
                        name,
                        office,
                        date: formatDate(),
                        trainings: 0,
                    };

                    approved.unshift(approvedRecord);
                    const approvedRow = createApprovedRow(approved[0]);
                    approvedBody.prepend(approvedRow);

                    row.remove();
                    updatePendingState();
                    applyOfficeFilter();
                    refreshIcons();

                    showToast(data.message || `${name} was approved for ${office}.`);
                    focusNextPending();
                } catch (error) {
                    showToast('Unable to approve account.');
                }
            };

            const openReject = (row, trigger) => {
                rejectRow = row;

                document.getElementById('rejectName').textContent = row.dataset.name;
                setOfficePill(document.getElementById('rejectOffice'), row.dataset.office);

                const form = document.getElementById('rejectForm');
                form.reset();
                document.getElementById('rejectReason').value = '';

                rejectModal?.open(trigger);
            };

            pendingBody.addEventListener('click', (event) => {
                const approveButton = event.target.closest('[data-approve]');
                if (approveButton) {
                    approveRequest(approveButton.closest('tr[data-row-id]'));
                    return;
                }

                const rejectButton = event.target.closest('[data-reject]');
                if (rejectButton) {
                    openReject(rejectButton.closest('tr[data-row-id]'), rejectButton);
                }
            });

            document.getElementById('rejectForm')?.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!rejectRow) return;

                const row = rejectRow;
                const reason = document.getElementById('rejectReason').value || 'No reason provided';
                const notes = document.getElementById('rejectNotes').value.trim();

                try {
                    const response = await fetch(rejectUrlTemplate.replace('__ID__', row.dataset.rowId), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ reason, notes }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to reject request.');
                        return;
                    }

                    const record = data.account ?? {
                        id: row.dataset.rowId,
                        name: row.dataset.name,
                        email: row.dataset.email,
                        office: row.dataset.office,
                        date: formatDate(),
                        reason: reason === 'Other' && notes ? notes : reason,
                    };

                    rejected.unshift(record);
                    rejectedList.insertBefore(
                        createRejectedItem(record),
                        rejectedList.firstElementChild || rejectedEmptyItem
                    );

                    row.remove();
                    updatePendingState();
                    updateRejectedState();
                    refreshIcons();

                    rejectModal?.close();
                    rejectRow = null;
                    showToast(data.message || `${record.name}'s request was rejected.`);
                    focusNextPending();
                } catch (error) {
                    showToast('Unable to reject request.');
                }
            });

            // ----- Approved accounts -----
            const createApprovedRow = (account) => {
                const row = document.createElement('tr');
                row.className = 'account-row border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]';
                row.dataset.rowId = account.id;
                row.dataset.office = account.office;
                row.dataset.name = account.name;
                row.dataset.trainings = account.trainings;

                row.innerHTML = `
                    <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">${escapeHtml(account.name)}</td>
                    <td class="px-4 py-3.5">${officePill(account.office)}</td>
                    <td class="px-4 py-3.5">
                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap text-[11px] font-bold text-[#10B981]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#10B981]" aria-hidden="true"></span>
                            Approved
                        </span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-[11px] text-slate-500">${escapeHtml(account.date)}</td>
                    <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                        <span data-trainings-value>${escapeHtml(account.trainings)}</span>
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex flex-nowrap items-center gap-1.5">
                            <button type="button" data-assign aria-label="Assign training to ${escapeHtml(account.name)}"
                                class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#4318FF] px-2.5
                                       text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#4318FF]/40">
                                <i data-lucide="calendar-plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Assign
                            </button>
                            <button type="button" data-remove aria-label="Remove ${escapeHtml(account.name)}"
                                class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#EF4444] px-2.5
                                       text-[10px] font-bold text-white shadow-sm transition hover:bg-[#DC2626] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#EF4444]/40">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                Remove
                            </button>
                        </div>
                    </td>
                `;

                return row;
            };

            const applyOfficeFilter = () => {
                const value = officeFilter.value;
                let visible = 0;

                approvedBody.querySelectorAll('tr[data-row-id]').forEach((row) => {
                    const show = value === 'all' || row.dataset.office === value;
                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });

                approvedEmptyText.textContent = value === 'all'
                    ? 'No approved accounts to show.'
                    : `No approved accounts in ${value}.`;

                approvedEmptyRow.classList.toggle('hidden', visible !== 0);
            };

            officeFilter.addEventListener('change', applyOfficeFilter);

            const openAssign = (row, trigger) => {
                assignRow = row;

                document.getElementById('assignName').textContent = row.dataset.name;
                setOfficePill(document.getElementById('assignOffice'), row.dataset.office);

                const dateInput = document.getElementById('assignDate');
                if (dateInput && !dateInput.value) {
                    dateInput.value = new Date().toISOString().slice(0, 10);
                }

                assignModal?.open(trigger);
            };

            const openRemove = (row, trigger) => {
                removeRow = row;

                document.getElementById('removeName').textContent = row.dataset.name;
                setOfficePill(document.getElementById('removeOffice'), row.dataset.office);

                removeModal?.open(trigger);
            };

            approvedBody.addEventListener('click', (event) => {
                const assignButton = event.target.closest('[data-assign]');
                if (assignButton) {
                    openAssign(assignButton.closest('tr[data-row-id]'), assignButton);
                    return;
                }

                const removeButton = event.target.closest('[data-remove]');
                if (removeButton) {
                    openRemove(removeButton.closest('tr[data-row-id]'), removeButton);
                }
            });

            document.getElementById('assignForm')?.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!assignRow) return;

                try {
                    const response = await fetch(assignUrlTemplate.replace('__ID__', assignRow.dataset.rowId), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            training: document.getElementById('assignTraining')?.value,
                            date: document.getElementById('assignDate')?.value,
                            role: document.getElementById('assignRole')?.value,
                            notes: document.getElementById('assignNotes')?.value.trim() || null,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || Object.values(data.errors ?? {})[0]?.[0] || 'Unable to assign training.');
                        return;
                    }

                    const trainings = Number(assignRow.dataset.trainings || 0) + 1;
                    assignRow.dataset.trainings = String(trainings);
                    const value = assignRow.querySelector('[data-trainings-value]');
                    if (value) value.textContent = String(trainings);

                    const name = assignRow.dataset.name;
                    assignModal?.close();
                    assignRow = null;
                    showToast(data.message || `Training assigned to ${name}.`);
                } catch (error) {
                    showToast('Unable to assign training.');
                }
            });

            document.getElementById('removeConfirm')?.addEventListener('click', async () => {
                if (!removeRow) return;

                try {
                    const response = await fetch(removeUrlTemplate.replace('__ID__', removeRow.dataset.rowId), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to remove account.');
                        return;
                    }

                    const name = removeRow.dataset.name;
                    removeRow.remove();
                    applyOfficeFilter();
                    refreshIcons();

                    removeModal?.close();
                    removeRow = null;
                    showToast(data.message || `${name}'s account was removed.`);
                    officeFilter.focus({ preventScroll: true });
                } catch (error) {
                    showToast('Unable to remove account.');
                }
            });

            // ----- Rejected history -----
            const createRejectedItem = (record) => {
                const item = document.createElement('li');
                item.className = 'flex items-start gap-3 rounded-lg border border-slate-200 px-3 py-3';
                item.dataset.rejectedId = record.id;

                item.innerHTML = `
                    <span aria-hidden="true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[11px] font-bold text-[#B91C1C]">
                        ${escapeHtml(initials(record.name))}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-[12px] font-bold text-[#1B2559]">${escapeHtml(record.name)}</p>
                            ${officePill(record.office)}
                        </div>
                        <p class="mt-0.5 break-all text-[11px] text-slate-500">${escapeHtml(record.email)}</p>
                        <p class="mt-1 inline-flex items-center gap-1 text-[10px] font-semibold text-[#B91C1C]">
                            <i data-lucide="circle-alert" class="h-3 w-3" aria-hidden="true"></i>
                            ${escapeHtml(record.reason)}
                        </p>
                    </div>
                    <span class="shrink-0 whitespace-nowrap text-[10px] font-semibold text-slate-400">${escapeHtml(record.date)}</span>
                `;

                return item;
            };

            const updateRejectedState = () => {
                const count = rejectedList.querySelectorAll('[data-rejected-id]').length;
                const label = count === 1 ? 'request' : 'requests';

                rejectedCountText.textContent = `${count} ${label} kept for audit`;
                rejectedEmptyItem.classList.toggle('hidden', count !== 0);
            };

            document.getElementById('rejectedOpen')?.addEventListener('click', (event) => {
                rejectedModal?.open(event.currentTarget);
            });

            // ----- Initial paint -----
            updatePendingState();
            updateRejectedState();
            applyOfficeFilter();
        })();
    </script>
@endpush
