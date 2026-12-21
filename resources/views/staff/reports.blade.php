@extends('layouts.staff')

@section('title', 'Activity Reports | SDU-STMS')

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
                        Your Activity Reports
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Track your actions including training participation, certificate submissions, and profile updates.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section
            aria-labelledby="action-history-heading"
            class="rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm"
        >
            <h2 id="action-history-heading" class="text-[16px] font-bold leading-tight text-[#1B2559]">
                Action History
            </h2>
            <p class="mt-1 text-[13px] leading-snug text-[#1B2559]">
                Your activities performed in the system.
            </p>

            <div class="no-print mt-4 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <label for="activityFilter" class="text-[12px] font-bold text-[#1B2559]">Filter:</label>
                    <select
                        id="activityFilter"
                        class="h-9 min-w-40 rounded-lg border border-[#1A237E] bg-white px-3 text-[11px]
                               font-semibold text-[#1B2559] shadow-sm focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                    >
                        <option value="all">All Actions</option>
                        @foreach ($actionTypes ?? [] as $typeKey => $typeLabel)
                            <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex w-full flex-wrap items-center justify-end gap-2 xl:w-auto">
                    <button
                        type="button"
                        id="exportReportButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                               text-[12px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                        Export CSV
                    </button>

                    <button
                        type="button"
                        id="exportExcelButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                               text-[12px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="file-spreadsheet" class="h-4 w-4" aria-hidden="true"></i>
                        Export Excel
                    </button>

                    <button
                        type="button"
                        id="printReportButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-slate-200
                               bg-slate-100 px-3.5 text-[12px] font-semibold text-slate-700 shadow-sm transition-all
                               duration-150 hover:-translate-y-0.5 hover:bg-slate-200 hover:shadow-md
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                        Print
                    </button>

                    <button
                        type="button"
                        id="openRecycleBinButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-violet-200
                               bg-violet-50 px-3.5 text-[12px] font-semibold text-violet-800 shadow-sm transition
                               hover:bg-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-500/30"
                    >
                        <i data-lucide="archive" class="h-4 w-4" aria-hidden="true"></i>
                        Recycle Bin
                    </button>

                    <button
                        type="button"
                        id="clearReportButton"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-red-200
                               bg-white px-3.5 text-[12px] font-semibold text-red-700 shadow-sm transition
                               hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30
                               xl:ml-2"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Clear Report Section
                    </button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[900px] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-8 w-[11%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                            <th scope="col" class="h-8 w-[10%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Time</th>
                            <th scope="col" class="h-8 w-[23%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            <th scope="col" class="h-8 w-[42%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Details</th>
                            <th scope="col" class="h-8 w-[14%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Status</th>
                        </tr>
                    </thead>
                    <tbody id="staffReportBody">
                        @forelse ($reports ?? [] as $report)
                            <tr data-report-row data-action-type="{{ $report['type'] }}" class="border-t border-slate-100">
                                <td class="whitespace-nowrap px-3 py-3.5 text-[11px] font-semibold text-[#1B2559]">{{ $report['date'] }}</td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-[11px] text-slate-500">{{ $report['time'] }}</td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full bg-[#EDE9FE] px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-[#6D28D9] ring-1 ring-inset ring-[#8B5CF6]/20">
                                        {{ $report['action'] }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 text-[11px] leading-snug text-slate-600">{{ $report['details'] }}</td>
                                <td class="px-3 py-3.5 text-[11px] font-semibold text-[#10B981]">Recorded</td>
                            </tr>
                        @empty
                            <tr id="staffReportEmptyRow">
                                <td colspan="5" class="px-3 py-8 text-center text-[12px] text-slate-500">
                                    No activity records yet.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="staffReportFilterEmpty" class="hidden">
                            <td colspan="5" class="px-3 py-8 text-center text-[12px] text-slate-500">No records match the selected filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div
        id="recycleBinModal"
        class="no-print fixed inset-0 z-50 hidden grid place-items-center overflow-y-auto bg-black/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="recycleBinTitle"
        aria-describedby="recycleBinDescription"
        aria-hidden="true"
    >
        <div class="max-h-[90vh] w-full max-w-4xl overflow-y-auto rounded-2xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl sm:p-7">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 id="recycleBinTitle" class="text-[26px] font-bold leading-tight text-[#111827]">
                        Recycle Bin (data)
                    </h2>
                    <p id="recycleBinDescription" class="mt-2 max-w-3xl text-[13px] leading-snug text-slate-500">
                        Cleared activity records and removed trainings appear here. Restore within
                        <strong class="font-bold text-[#1B2559]">30 days</strong> of deletion.
                        Entries can be recovered where supported, or removed permanently.
                    </p>
                </div>
                <button
                    type="button"
                    data-recycle-bin-close
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-slate-100 focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    aria-label="Close recycle bin"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <label for="recycleBinFilter" class="text-[12px] font-bold text-[#1B2559]">Filter:</label>
                    <select
                        id="recycleBinFilter"
                        class="h-10 w-48 rounded-lg border border-[#1A237E] bg-white px-3 text-[11px]
                               font-semibold text-[#1B2559] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                    >
                        <option value="all">All actions</option>
                        <option value="training-participation">Training Participation</option>
                        <option value="certificate-submitted">Certificate Submitted</option>
                        <option value="profile-updated">Profile Updated</option>
                        <option value="training-completed">Training Completed</option>
                    </select>
                </div>

                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        id="recycleRestoreAll"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#4318FF] px-3
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                        Restore all
                    </button>

                    <button
                        type="button"
                        id="recycleDeleteAll"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#EF4444] px-3
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Delete all
                    </button>
                </div>
            </div>

            <p id="recycleBinTotal" class="mt-4 text-[11px] font-bold text-[#1B2559]">Total Items: 0</p>

            <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[560px] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-9 w-[30%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date Removed</th>
                            <th scope="col" class="h-9 w-[25%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            <th scope="col" class="h-9 w-[30%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Detail</th>
                            <th scope="col" class="h-9 w-[15%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="recycleBinBody">
                        <tr>
                            <td colspan="4" class="px-3 py-6 text-center text-[12px] text-slate-500">
                                Recycle bin is empty
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('recycleBinModal');
            const openButton = document.getElementById('openRecycleBinButton');
            const closeButtons = modal?.querySelectorAll('[data-recycle-bin-close]') ?? [];
            const csrfToken = @json(csrf_token());
            const clearUrl = @json(route('staff.reports.clear'));
            const recycleUrl = @json(route('staff.reports.recycle'));
            const restoreUrlTemplate = @json(route('staff.reports.recycle.restore', ['id' => '__ID__']));
            const deleteTrashedUrlTemplate = @json(route('staff.reports.recycle.delete', ['id' => '__ID__']));
            const emptyRecycleUrl = @json(route('staff.reports.recycle.empty'));
            const recycleBody = document.getElementById('recycleBinBody');
            const recycleTotal = document.getElementById('recycleBinTotal');
            const exportCsvUrl = @json(route('staff.reports.export', ['format' => 'csv']));
            const exportXlsUrl = @json(route('staff.reports.export', ['format' => 'xlsx']));
            const printUrl = @json(route('staff.reports.print'));
            const activityFilter = document.getElementById('activityFilter');
            const reportRows = [...document.querySelectorAll('[data-report-row]')];
            const filterEmpty = document.getElementById('staffReportFilterEmpty');
            let lastOpener = null;

            const applyReportFilter = () => {
                const value = activityFilter?.value ?? 'all';
                let visible = 0;
                reportRows.forEach((row) => {
                    const show = value === 'all' || row.dataset.actionType === value;
                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });
                filterEmpty?.classList.toggle('hidden', visible !== 0);
            };

            activityFilter?.addEventListener('change', applyReportFilter);

            document.getElementById('printReportButton')?.addEventListener('click', () => {
                window.open(`${printUrl}?type=${encodeURIComponent(activityFilter?.value ?? 'all')}`, '_blank', 'noopener');
            });

            document.getElementById('exportReportButton')?.addEventListener('click', () => {
                window.location.href = `${exportCsvUrl}?type=${encodeURIComponent(activityFilter?.value ?? 'all')}`;
            });

            document.getElementById('exportExcelButton')?.addEventListener('click', () => {
                window.location.href = `${exportXlsUrl}?type=${encodeURIComponent(activityFilter?.value ?? 'all')}`;
            });

            const closeModal = () => {
                if (!modal) return;

                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                lastOpener?.focus();
            };

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            const loadRecycleBin = async () => {
                if (!recycleBody) return;
                recycleBody.innerHTML = '<tr><td colspan="4" class="px-3 py-6 text-center text-[12px] text-slate-500">Loading...</td></tr>';
                try {
                    const response = await fetch(recycleUrl, { headers: { 'Accept': 'application/json' } });
                    const data = await response.json();
                    const items = data.items ?? [];
                    if (recycleTotal) recycleTotal.textContent = `Total Items: ${items.length}`;
                    if (!items.length) {
                        recycleBody.innerHTML = '<tr><td colspan="4" class="px-3 py-6 text-center text-[12px] text-slate-500">Recycle bin is empty</td></tr>';
                        return;
                    }
                    recycleBody.innerHTML = items.map((item) => `
                        <tr class="border-t border-slate-100">
                            <td class="px-3 py-2.5 text-[11px] text-slate-600">${escapeHtml(item.deleted_at ?? '—')}</td>
                            <td class="px-3 py-2.5 text-[11px] font-semibold text-[#1B2559]">${escapeHtml(item.action)}</td>
                            <td class="px-3 py-2.5 text-[11px] text-slate-600">${escapeHtml(item.details)}</td>
                            <td class="px-3 py-2.5">
                                <button type="button" data-recycle-restore="${item.id}" class="rounded-md bg-[#4318FF] px-2 py-1 text-[10px] font-bold text-white">Restore</button>
                                <button type="button" data-recycle-delete="${item.id}" class="ml-1 rounded-md bg-[#EF4444] px-2 py-1 text-[10px] font-bold text-white">Delete</button>
                            </td>
                        </tr>`).join('');
                } catch (error) {
                    recycleBody.innerHTML = '<tr><td colspan="4" class="px-3 py-6 text-center text-[12px] text-red-600">Unable to load recycle bin.</td></tr>';
                }
            };

            openButton?.addEventListener('click', () => {
                if (!modal) return;

                lastOpener = openButton;
                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                modal.querySelector('[data-recycle-bin-close]')?.focus();
                loadRecycleBin();
            });

            modal?.addEventListener('click', async (event) => {
                const restoreBtn = event.target.closest('[data-recycle-restore]');
                const deleteBtn = event.target.closest('[data-recycle-delete]');
                if (restoreBtn) {
                    await fetch(restoreUrlTemplate.replace('__ID__', restoreBtn.dataset.recycleRestore), {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    window.location.reload();
                } else if (deleteBtn) {
                    await fetch(deleteTrashedUrlTemplate.replace('__ID__', deleteBtn.dataset.recycleDelete), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    loadRecycleBin();
                }
            });

            document.getElementById('recycleRestoreAll')?.addEventListener('click', async () => {
                const buttons = [...recycleBody.querySelectorAll('[data-recycle-restore]')];
                await Promise.all(buttons.map((btn) => fetch(restoreUrlTemplate.replace('__ID__', btn.dataset.recycleRestore), {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                })));
                window.location.reload();
            });

            document.getElementById('recycleDeleteAll')?.addEventListener('click', async () => {
                await fetch(emptyRecycleUrl, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                });
                loadRecycleBin();
            });

            document.getElementById('clearReportButton')?.addEventListener('click', async () => {
                const response = await fetch(clearUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ type: activityFilter?.value ?? 'all' }),
                });
                if (response.ok) window.location.reload();
            });

            closeButtons.forEach((button) => {
                button.addEventListener('click', closeModal);
            });

            modal?.addEventListener('click', (event) => {
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        });
    </script>
@endpush