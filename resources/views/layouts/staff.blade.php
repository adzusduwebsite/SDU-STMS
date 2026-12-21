<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Staff | SDU-STMS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html {
            font-size: 100%;
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-sans);
        }

        /* The shared type scale lives in resources/css/app.css. */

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

        <x-staff-sidebar :office="$office ?? null" />

        <!-- Main column -->
        <div class="relative flex min-w-0 flex-1 flex-col">
            <div id="stmsPrintLetterhead" class="stms-print-letterhead">
                @include('partials.letterhead')
            </div>

            @yield('content')

            <!-- Shared notifications control -->
            <button
                type="button"
                class="absolute right-4 top-8 z-20 flex h-9 w-9 items-center justify-center rounded-lg
                       bg-[#4318FF] text-white shadow-sm transition hover:bg-[#3510D6]
                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40
                       sm:right-6 sm:top-10 lg:right-8"
                aria-label="Notifications"
            >
                <i data-lucide="bell" class="h-5 w-5"></i>
            </button>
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

    <x-notification-center />

    @stack('scripts')
</body>
</html>
