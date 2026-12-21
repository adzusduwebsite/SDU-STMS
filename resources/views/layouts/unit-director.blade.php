<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SDU Director | SDU-STMS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html {
            font-size: 100%;
            scroll-behavior: smooth;
        }

        /* Compensate for the scrollbar while a modal locks body scrolling. */
        body.scroll-locked {
            overflow: hidden;
            padding-right: var(--scrollbar-width, 0px);
        }

        body {
            font-family: var(--font-sans);
        }

        /* The shared type scale lives in resources/css/app.css. */

        /* Shared modal close icon (no hover animation). */
        .event-modal-close svg {
            stroke-width: 3;
        }

        .stms-print-letterhead {
            display: none;
        }

        @media print {
            .stms-print-letterhead {
                display: block !important;
                width: 100%;
                margin: 0 0 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen overflow-x-hidden bg-[#F4F7FE] text-[#1B2559] antialiased">

    <div class="min-h-screen md:flex">

        <x-unit-director-sidebar />

        <!-- Main column -->
        <div class="relative flex min-w-0 flex-1 flex-col">
            <!-- Shared Director actions (Send Notification + notifications bell) -->
            <div class="relative z-20 flex flex-wrap items-center justify-end gap-2 px-4 pt-4 sm:px-6 lg:pointer-events-none lg:absolute lg:right-8 lg:top-10 lg:px-0 lg:pt-0">
                <button
                    type="button"
                    data-send-notification-open
                    aria-haspopup="dialog"
                    class="pointer-events-auto flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#64748B]
                           px-3.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#475569]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#64748B]/40"
                >
                    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                    Send Notification
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </button>

                <button
                    type="button"
                    class="pointer-events-auto flex h-9 w-9 items-center justify-center rounded-lg
                           bg-[#4318FF] text-white shadow-sm transition hover:bg-[#3510D6]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    aria-label="Notifications"
                >
                    <i data-lucide="bell" class="h-5 w-5"></i>
                </button>
            </div>

            <div id="stmsPrintLetterhead" class="stms-print-letterhead">
                @include('partials.letterhead')
            </div>

            @yield('content')
        </div>
    </div>

    <!-- Confirm Logout modal -->
    <div
        id="logout-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logout-title"
        aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            id="logout-panel"
            class="w-full max-w-sm scale-95 rounded-xl bg-white p-6 shadow-xl transition-transform duration-200"
        >
            <h2 id="logout-title" class="text-lg font-semibold text-gray-900">Confirm Logout</h2>
            <p class="mt-2 text-sm text-gray-600">Are you sure you want to log out of your account?</p>

            <div class="mt-6 flex justify-end gap-3">
                <button
                    type="button"
                    id="logout-cancel"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 transition-colors
                           hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-400"
                >
                    Cancel
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors
                               hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400"
                    >
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Logout modal script -->
    <script>
        (() => {
            const modal     = document.getElementById('logout-modal');
            const panel     = document.getElementById('logout-panel');
            const openBtn   = document.getElementById('logout-open');
            const cancelBtn = document.getElementById('logout-cancel');

            if (!modal || !openBtn) return;

            const open = () => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                panel.classList.replace('scale-95', 'scale-100');
                modal.setAttribute('aria-hidden', 'false');
                cancelBtn.focus();
            };

            const close = () => {
                modal.classList.add('opacity-0', 'pointer-events-none');
                panel.classList.replace('scale-100', 'scale-95');
                modal.setAttribute('aria-hidden', 'true');
                openBtn.focus();
            };

            openBtn.addEventListener('click', open);
            cancelBtn.addEventListener('click', close);

            modal.addEventListener('click', (e) => {
                if (e.target === modal) close();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') close();
            });
        })();
    </script>

    <!-- Send Notification modal (shared across Director pages) -->
    <div
        id="send-notification-modal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel w-full max-w-[560px] rounded-xl border-[4px] border-[#1A237E] bg-white shadow-2xl focus:outline-none"
                role="dialog"
                aria-modal="true"
                aria-labelledby="send-notification-title"
                tabindex="-1"
            >
                <form class="p-6" data-send-notification-form>
                    <div class="flex items-center justify-between gap-4">
                        <h2 id="send-notification-title" class="text-[24px] font-bold text-black">
                            Send Notification
                        </h2>

                        <button
                            type="button"
                            data-send-notification-close
                            class="event-modal-close flex h-4 w-4 shrink-0 cursor-pointer items-center justify-center
                                   text-[#1B2559] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                            aria-label="Close send notification"
                        >
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <div class="mt-5">
                        <label for="notificationRecipients" class="text-[13px] font-bold text-[#1B2559]">
                            Recipients
                        </label>

                        <div class="relative mt-1.5">
                            <select
                                id="notificationRecipients"
                                data-notification-recipients
                                class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-9 text-[14px] text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                <option value="all">All Office Heads and Staff</option>
                                <option value="office-heads">All Office Heads</option>
                                <option value="staff">All Staff</option>
                                <option value="specific">Specific staff member</option>
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>

                    <div class="mt-4 hidden" data-notification-specific-wrap>
                        <label for="notificationSpecific" class="text-[13px] font-bold text-[#1B2559]">
                            Specific recipient
                        </label>

                        <div class="relative mt-1.5">
                            <select
                                id="notificationSpecific"
                                class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white
                                       pl-3 pr-9 text-[14px] text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                @foreach ($notificationRecipients ?? [] as $recipient)
                                    <option value="{{ $recipient->id }}">
                                        {{ $recipient->name }} ({{ $recipient->role === 'office_head' ? 'Office Head' : 'Staff' }}, {{ $recipient->office?->code ?? 'SDU' }})
                                    </option>
                                @endforeach
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="notificationTitle" class="text-[13px] font-bold text-[#1B2559]">
                            Title
                        </label>

                        <input
                            type="text"
                            id="notificationTitle"
                            class="mt-1.5 h-10 w-full rounded-lg border border-slate-300 bg-white px-3
                                   text-[14px] text-[#1B2559] shadow-sm transition
                                   focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                        >
                    </div>

                    <div class="mt-4">
                        <label for="notificationMessage" class="text-[13px] font-bold text-[#1B2559]">
                            Message
                        </label>

                        <textarea
                            id="notificationMessage"
                            class="mt-1.5 h-[112px] w-full resize-y rounded-lg border border-slate-300 bg-white
                                   px-3 py-2 text-[14px] text-[#1B2559] shadow-sm transition
                                   focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                        ></textarea>
                    </div>

                    <div class="mt-5 flex justify-end gap-3">
                        <button
                            type="button"
                            data-send-notification-close
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#EF4444] px-5
                                   text-[13px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                        >
                            <i data-lucide="x" class="h-4 w-4"></i>
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-5
                                   text-[13px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="send" class="h-4 w-4"></i>
                            Send
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Send Notification modal script -->
    <script>
        (() => {
            const modal = document.getElementById('send-notification-modal');
            if (!modal) return;

            const panel = modal.querySelector('[role="dialog"]');
            const form = modal.querySelector('[data-send-notification-form]');
            const recipients = modal.querySelector('[data-notification-recipients]');
            const specificWrap = modal.querySelector('[data-notification-specific-wrap]');
            let activeTrigger = null;

            const syncSpecificRecipient = () => {
                const isSpecific = recipients?.value === 'specific';
                specificWrap?.classList.toggle('hidden', !isSpecific);
            };

            const lockScroll = () => {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

                document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                document.body.classList.add('scroll-locked');
            };

            const unlockScroll = () => {
                document.body.classList.remove('scroll-locked');
            };

            const open = (trigger) => {
                activeTrigger = trigger || document.activeElement;
                lockScroll();
                modal.classList.remove('hidden');
                syncSpecificRecipient();
                panel?.focus({ preventScroll: true });
            };

            const close = () => {
                modal.classList.add('hidden');
                unlockScroll();

                if (activeTrigger && document.contains(activeTrigger)) {
                    activeTrigger.focus({ preventScroll: true });
                }

                activeTrigger = null;
            };

            document.querySelectorAll('[data-send-notification-open]').forEach((trigger) => {
                trigger.addEventListener('click', () => open(trigger));
            });

            modal.querySelectorAll('[data-send-notification-close]').forEach((button) => {
                button.addEventListener('click', close);
            });

            recipients?.addEventListener('change', syncSpecificRecipient);

            modal.addEventListener('click', (event) => {
                if (panel && !panel.contains(event.target)) {
                    close();
                }
            });

            const showMiniToast = (message) => {
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-5 right-5 z-[90] rounded-lg bg-[#1B2559] px-4 py-2 text-[12px] font-bold text-white shadow-lg';
                toast.textContent = message;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 3500);
            };

            form?.addEventListener('submit', async (event) => {
                event.preventDefault();

                const title = document.getElementById('notificationTitle')?.value.trim() ?? '';
                const message = document.getElementById('notificationMessage')?.value.trim() ?? '';
                const specific = document.getElementById('notificationSpecific')?.value ?? '';
                const recipientsValue = recipients?.value ?? 'all';

                if (!title || !message) {
                    showMiniToast('Enter a title and message.');
                    return;
                }

                const payload = {
                    recipients: recipientsValue,
                    specific_recipient: recipientsValue === 'specific' ? specific : null,
                    title,
                    message,
                };

                try {
                    const response = await fetch(@json(route('notifications.send')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify(payload),
                    });
                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        showMiniToast(data.message || Object.values(data.errors ?? {})[0]?.[0] || 'Unable to send notification.');
                        return;
                    }

                    form.reset();
                    close();
                    showMiniToast(data.message || 'Notification sent.');
                } catch (error) {
                    showMiniToast('Unable to send notification.');
                }
            });

            // Keep Tab focus inside the open dialog.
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

            syncSpecificRecipient();
        })();
    </script>

    <x-notification-center />

    @stack('scripts')
</body>
</html>
