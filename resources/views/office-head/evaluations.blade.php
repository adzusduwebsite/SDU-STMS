@extends('layouts.office-head')

@section('title', 'Training Evaluations | SDU-STMS')

@push('styles')
    <style>
        .evaluation-row:hover {
            background-color: #FAFBFF;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-modal],
            [data-modal-panel] {
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        if (false) {
        $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));

        $evaluations = [
            [
                'title' => 'Livelihood Program Design Workshop',
                'office' => $officeCode,
                'date' => 'Jun 3, 2026',
                'participants' => '',
                'feedback' => '',
                'rating' => '',
            ],
        ];
        }
    @endphp

    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Training Evaluations
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Record evaluation feedback for conducted training events in your office. Attended trainings are not evaluated.
                    </p>
                </div>
            </div>

        </div>
    </header>

    <!-- Main content -->
    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section aria-labelledby="evaluations-heading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 id="evaluations-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Conducted trainings
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Training records marked as Conducted that belong to your office and its staff.
                        </p>
                    </div>

                    <button
                        type="button"
                        data-modal-open="evaluationModal"
                        class="no-print inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                        Add evaluation
                    </button>
                </div>

                <!-- Compact summary -->
                <div class="mt-4 grid gap-2 sm:grid-cols-3">
                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-[#F8FAFC] px-3 py-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#EEF2FF] text-[#1A237E]">
                            <i data-lucide="clipboard-check" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p id="statConducted" class="text-[16px] font-bold leading-none text-[#1B2559]">{{ count($evaluations) }}</p>
                            <p class="mt-1 text-[10px] font-semibold text-slate-500">Conducted trainings</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-[#F8FAFC] px-3 py-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#ECFDF5] text-[#047857]">
                            <i data-lucide="message-square-text" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p id="statEvaluated" class="text-[16px] font-bold leading-none text-[#1B2559]">0</p>
                            <p class="mt-1 text-[10px] font-semibold text-slate-500">Evaluations recorded</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-lg border border-slate-200 bg-[#F8FAFC] px-3 py-2.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#FFFBEB] text-[#B45309]">
                            <i data-lucide="star" class="h-4 w-4" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <p id="statAverage" class="text-[16px] font-bold leading-none text-[#1B2559]">—</p>
                            <p class="mt-1 text-[10px] font-semibold text-slate-500">Average overall rating</p>
                        </div>
                    </div>
                </div>

                      <!-- Filters -->
                <div class="no-print mt-4 flex flex-wrap items-end gap-x-4 gap-y-3">
                    <p class="ml-auto self-end pb-1.5 text-[12px] font-bold text-[#1B2559]">
                        <span id="evaluationCount">{{ count($evaluations) }}</span>
                        <span id="evaluationCountLabel">{{ count($evaluations) === 1 ? 'training' : 'trainings' }}</span>
                    </p>
                </div>
                <!-- Conducted trainings table -->
                <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
                    <table id="evaluationsTable" class="w-full min-w-[980px] border-collapse text-left">
                        <thead class="bg-[#F4F7FE]">
                            <tr>
                                <th scope="col" class="h-8 w-[22%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training title</th>
                                <th scope="col" class="h-8 w-[8%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Office</th>
                                <th scope="col" class="h-8 w-[10%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                <th scope="col" class="h-8 w-[14%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participants responded</th>
                                <th scope="col" class="h-8 w-[24%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Feedback summary</th>
                                <th scope="col" class="h-8 w-[12%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Overall rating</th>
                                <th scope="col" class="no-print h-8 w-[10%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            </tr>
                        </thead>
                        <tbody id="evaluationsBody">
                            @foreach ($evaluations as $evaluation)
                                <tr
                                    data-evaluation-row
                                    data-id="{{ $evaluation['id'] }}"
                                    data-title="{{ $evaluation['title'] }}"
                                    data-participants="{{ $evaluation['participants'] }}"
                                    data-feedback="{{ $evaluation['feedback'] }}"
                                    data-role-feedback="{{ $evaluation['role_feedback'] ?? '' }}"
                                    data-rating="{{ $evaluation['rating'] }}"
                                    class="evaluation-row border-t border-slate-100 transition-colors"
                                >
                                    <td class="px-3 py-3.5 text-[12px] font-semibold leading-[16px] text-[#1B2559]">
                                        {{ $evaluation['title'] }}
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <span class="inline-flex items-center rounded-full bg-[#EEF2FF] px-2.5 py-0.5 text-[10px] font-bold text-[#1A237E]">
                                            {{ $evaluation['office'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-500">
                                        {{ $evaluation['date'] }}
                                    </td>
                                    <td data-cell="participants" class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-400">
                                        —
                                    </td>
                                    <td data-cell="feedback" class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-400">
                                        —
                                    </td>
                                    <td data-cell="rating" class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-400">
                                        —
                                    </td>
                                    <td class="no-print px-3 py-3.5">
                                        <button
                                            type="button"
                                            data-edit-evaluation
                                            class="inline-flex h-8 items-center justify-center gap-1 whitespace-nowrap rounded-md bg-[#1A237E] px-2.5
                                                   text-[10px] font-bold text-white shadow-sm transition hover:bg-[#151C63]
                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                                        >
                                            <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <!-- Add / Edit evaluation modal -->
    <div
        id="evaluationModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="evaluationModalTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="w-full max-w-[560px] scale-95 rounded-2xl border-[4px] border-[#1A237E] bg-white p-6 shadow-xl transition-transform duration-200"
        >
            <div class="mb-5 flex items-center justify-between gap-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#EEF2FF] text-[#1A237E]">
                        <i data-lucide="clipboard-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 id="evaluationModalTitle" class="text-xl font-bold text-[#1B2559]">Add evaluation</h2>
                        <p class="mt-0.5 text-[11px] leading-snug text-slate-500">
                            Record participant feedback and an overall rating.
                        </p>
                    </div>
                </div>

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

            <form id="evaluationForm" class="space-y-4">
                @csrf

                <div class="flex flex-col">
                    <label for="evaluationTraining" class="mb-1.5 text-sm font-bold text-[#1B2559]">
                        Training <span class="required-marker" aria-hidden="true">*</span>
                    </label>
                    <select
                        id="evaluationTraining" name="training" required
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    >
                        @foreach ($evaluations as $evaluation)
                            <option value="{{ $evaluation['id'] }}">{{ $evaluation['title'] }} ({{ $evaluation['office'] }}, {{ $evaluation['date'] }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="flex flex-col">
                        <label for="evaluationParticipants" class="mb-1.5 text-sm font-bold text-[#1B2559]">Participants responded</label>
                        <input
                            type="number" id="evaluationParticipants" name="participants" min="0" placeholder="e.g., 24"
                            class="rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                    </div>

                    <div class="flex flex-col">
                        <label for="evaluationRating" class="mb-1.5 text-sm font-bold text-[#1B2559]">Overall rating</label>
                        <select
                            id="evaluationRating" name="rating"
                            class="rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm transition
                                   focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                        >
                            <option value="">No rating yet</option>
                            <option value="4">4 — Excellent</option>
                            <option value="3">3 — Very Good</option>
                            <option value="2">2 — Good</option>
                            <option value="1">1 — Poor</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label for="evaluationFeedback" class="mb-1.5 text-sm font-bold text-[#1B2559]">Feedback summary</label>
                    <textarea
                        id="evaluationFeedback" name="feedback" rows="4"
                        placeholder="Summarize the feedback gathered from participants..."
                        class="min-h-24 resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    ></textarea>
                </div>

                <div class="flex flex-col">
                    <label for="evaluationRoleFeedback" class="mb-1.5 text-sm font-bold text-[#1B2559]">
                        Per-role feedback <span class="text-[11px] font-medium text-slate-400">(optional, e.g. Speaker or Facilitator)</span>
                    </label>
                    <textarea
                        id="evaluationRoleFeedback" name="role_feedback" rows="3"
                        placeholder="Notes specific to a speaker, facilitator, or other role..."
                        class="min-h-20 resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm transition
                               focus:border-[#4318FF] focus:outline-none focus:ring-4 focus:ring-[#4318FF]/10"
                    ></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button
                        type="button" data-modal-close
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#707EAE] px-4
                               text-[11px] font-semibold text-white shadow-sm transition hover:bg-[#5f6c99]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#707EAE]/40"
                    >
                        <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
                        Save evaluation
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Frontend-only feedback toast -->
    <div
        id="evaluationToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[360px]"
    >
        <div class="flex items-start gap-2.5 rounded-xl border border-[#10B981]/40 bg-white px-4 py-3 shadow-lg">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECFDF5] text-[#10B981]">
                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p id="evaluationToastText" class="text-[12px] font-semibold leading-snug text-[#1B2559]"></p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows = [...document.querySelectorAll('[data-evaluation-row]')];
            const csrfToken = @json(csrf_token());
            const evaluationStoreUrl = @json(route('office-head.evaluations.store'));
            const modal = document.getElementById('evaluationModal');
            const modalPanel = modal?.querySelector('[data-modal-panel]');
            const modalTitle = document.getElementById('evaluationModalTitle');
            const form = document.getElementById('evaluationForm');
            const trainingSelect = document.getElementById('evaluationTraining');
            const participantsInput = document.getElementById('evaluationParticipants');
            const feedbackInput = document.getElementById('evaluationFeedback');
            const roleFeedbackInput = document.getElementById('evaluationRoleFeedback');
            const ratingSelect = document.getElementById('evaluationRating');
            const statConducted = document.getElementById('statConducted');
            const statEvaluated = document.getElementById('statEvaluated');
            const statAverage = document.getElementById('statAverage');
            const toast = document.getElementById('evaluationToast');
            const toastText = document.getElementById('evaluationToastText');

            let editingRow = null;
            let lastOpener = null;
            let toastTimer = null;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const showToast = (message) => {
                if (!toast || !toastText) return;

                toastText.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3600);
            };

            const openModal = (id, opener) => {
                const target = document.getElementById(id);

                if (!target) return;

                lastOpener = opener || null;
                target.classList.remove('opacity-0', 'pointer-events-none');
                target.querySelector('[data-modal-panel]')?.classList.replace('scale-95', 'scale-100');
                target.setAttribute('aria-hidden', 'false');
                document.body.classList.add('scroll-locked');

                const focusTarget = target.querySelector('input:not([type="hidden"]), select, textarea')
                    || target.querySelector('[data-modal-close]');
                focusTarget?.focus();
            };

            const closeModal = (target) => {
                if (!target) return;

                target.classList.add('opacity-0', 'pointer-events-none');
                target.querySelector('[data-modal-panel]')?.classList.replace('scale-100', 'scale-95');
                target.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('scroll-locked');
                lastOpener?.focus();
            };

            const starIcon = '<svg viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';

            const renderRow = (row) => {
                const participants = row.dataset.participants;
                const feedback = row.dataset.feedback;
                const rating = row.dataset.rating;

                const participantsCell = row.querySelector('[data-cell="participants"]');
                const feedbackCell = row.querySelector('[data-cell="feedback"]');
                const ratingCell = row.querySelector('[data-cell="rating"]');

                if (participantsCell) {
                    participantsCell.innerHTML = participants
                        ? `<span class="inline-flex items-center rounded-md bg-[#F1F5F9] px-2 py-0.5 text-[11px] font-bold text-[#1B2559]">${escapeHtml(participants)}</span>`
                        : '<span class="text-slate-400">—</span>';
                }

                if (feedbackCell) {
                    feedbackCell.innerHTML = feedback
                        ? `<span class="line-clamp-2 max-w-[320px] text-[11px] leading-snug text-slate-600" title="${escapeHtml(feedback)}">${escapeHtml(feedback)}</span>`
                        : '<span class="text-slate-400">—</span>';
                }

                if (ratingCell) {
                    const ratingLabels = { 4: 'Excellent', 3: 'Very Good', 2: 'Good', 1: 'Poor' };
                    ratingCell.innerHTML = rating
                        ? `<span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#B45309]">${starIcon}${escapeHtml(rating)} / 4 — ${escapeHtml(ratingLabels[rating] ?? '')}</span>`
                        : '<span class="text-slate-400">—</span>';
                }
            };

            const refreshStats = () => {
                const evaluated = rows.filter((row) => row.dataset.rating !== '');
                const ratings = evaluated
                    .map((row) => Number(row.dataset.rating))
                    .filter((value) => !Number.isNaN(value));

                if (statConducted) statConducted.textContent = String(rows.length);
                if (statEvaluated) statEvaluated.textContent = String(evaluated.length);

                if (statAverage) {
                    statAverage.textContent = ratings.length
                        ? `${(ratings.reduce((sum, value) => sum + value, 0) / ratings.length).toFixed(1)} / 4`
                        : '—';
                }
            };

            rows.forEach(renderRow);
            refreshStats();

            document.querySelectorAll('[data-modal-open="evaluationModal"]').forEach((button) => {
                button.addEventListener('click', () => {
                    editingRow = null;
                    form?.reset();
                    trainingSelect.disabled = false;
                    modalTitle.textContent = 'Add evaluation';

                    const firstUnevaluated = rows.find((row) => row.dataset.rating === '');
                    trainingSelect.value = (firstUnevaluated ?? rows[0])?.dataset.id ?? '';

                    openModal('evaluationModal', button);
                });
            });

            document.querySelectorAll('[data-edit-evaluation]').forEach((button) => {
                button.addEventListener('click', () => {
                    const row = button.closest('[data-evaluation-row]');

                    if (!row) return;

                    editingRow = row;
                    modalTitle.textContent = 'Edit evaluation';
                    trainingSelect.value = row.dataset.id;
                    trainingSelect.disabled = true;
                    participantsInput.value = row.dataset.participants ?? '';
                    feedbackInput.value = row.dataset.feedback ?? '';
                    roleFeedbackInput.value = row.dataset.roleFeedback ?? '';
                    ratingSelect.value = row.dataset.rating ?? '';

                    openModal('evaluationModal', button);
                });
            });

            form?.addEventListener('submit', async (event) => {
                event.preventDefault();

                const row = editingRow ?? rows.find((item) => item.dataset.id === trainingSelect.value);

                if (!row) return;

                try {
                    const response = await fetch(evaluationStoreUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            training_record_id: row.dataset.id,
                            participants_responded: participantsInput.value.trim(),
                            feedback_summary: feedbackInput.value.trim(),
                            role_feedback: roleFeedbackInput.value.trim() || null,
                            overall_rating: ratingSelect.value || null,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to save evaluation.');
                        return;
                    }

                    row.dataset.participants = participantsInput.value.trim();
                    row.dataset.feedback = feedbackInput.value.trim();
                    row.dataset.roleFeedback = roleFeedbackInput.value.trim();
                    row.dataset.rating = ratingSelect.value;

                    renderRow(row);
                    refreshStats();
                    closeModal(modal);
                    showToast(data.message || `Evaluation saved for ${row.dataset.title}.`);
                    editingRow = null;
                } catch (error) {
                    showToast('Unable to save evaluation.');
                }
            });

            modal?.querySelectorAll('[data-modal-close]').forEach((button) => {
                button.addEventListener('click', () => closeModal(modal));
            });

            modal?.addEventListener('click', (event) => {
                if (modalPanel && !modalPanel.contains(event.target)) {
                    closeModal(modal);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (!modal || modal.getAttribute('aria-hidden') !== 'false') return;

                if (event.key === 'Escape') {
                    closeModal(modal);
                    return;
                }

                // Keep Tab focus inside the open dialog.
                if (event.key !== 'Tab') return;

                const focusable = [...modal.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), ' +
                    'select:not([disabled]), textarea:not([disabled]), ' +
                    '[tabindex]:not([tabindex="-1"])'
                )].filter((element) => element.getClientRects().length > 0);

                if (focusable.length === 0) return;

                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            });
        });
    </script>
@endpush
