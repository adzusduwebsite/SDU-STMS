<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Super Admin | SDU-STMS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        html { font-size: 100%; scroll-behavior: smooth; }
        body { font-family: var(--font-sans); }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen overflow-x-hidden bg-[#F4F7FE] text-[#1B2559] antialiased">
    <div class="min-h-screen md:flex">
        <aside class="flex w-full shrink-0 flex-col bg-[#1A237E] px-4 py-5 text-white md:sticky md:top-0 md:h-screen md:w-72">
            <div class="flex items-center gap-3">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-white p-1">
                    <img src="{{ asset('images/Logo.png') }}" alt="SDU logo" class="h-full w-full object-contain">
                </span>
                <div class="min-w-0">
                    <p class="text-[20px] font-bold uppercase leading-none tracking-wide text-white">Super Admin</p>
                    <p class="mt-1 text-[12px] leading-none text-white/80">SDU-STMS</p>
                </div>
            </div>

            <nav class="mt-8 space-y-1">
                <a
                    href="{{ route('superadmin.accounts') }}"
                    @class([
                        'flex items-center gap-3 rounded-lg px-4 py-3 text-[14px] font-bold transition-colors',
                        'bg-[#31398B] text-white' => request()->routeIs('superadmin.accounts'),
                        'text-white/90 hover:bg-white/10 hover:text-white' => ! request()->routeIs('superadmin.accounts'),
                    ])
                >
                    <i data-lucide="users" class="h-5 w-5 shrink-0"></i>
                    Account Management
                </a>
            </nav>

            <div class="mt-auto border-t border-[#31398B] pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-left text-[14px] font-bold text-white/90 transition hover:bg-white/10 hover:text-white">
                        <i data-lucide="log-out" class="h-5 w-5 shrink-0"></i>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-6 lg:p-8">
            <header class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">SDU-STMS</p>
                    <h2 class="text-[22px] font-bold leading-tight text-[#1B2559]">Super Admin Portal</h2>
                </div>
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-[#1B2559] shadow-sm">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#1A237E] text-white"><i data-lucide="shield-check" class="h-3.5 w-3.5"></i></span>
                    {{ auth()->user()?->name ?? 'Super Admin' }}
                </span>
            </header>

            @if (session('status'))
                <div class="mb-4 rounded-lg bg-[#10B981] px-4 py-2.5 text-[12px] font-bold text-white shadow-sm" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        if (window.lucide) window.lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
