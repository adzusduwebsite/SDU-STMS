<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Login | SDU-STMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen">
    <main id="superadminBackground" class="relative flex min-h-screen items-center justify-center bg-[#2F108D] bg-cover bg-center bg-no-repeat px-4 py-8">
        <div class="absolute inset-0 bg-[#2F108D]/70"></div>

        <div class="relative z-10 w-full max-w-[440px] rounded-[20px] bg-white px-8 py-10 text-center shadow-2xl sm:px-[45px]">
            <div class="mb-8">
                <img src="{{ asset('images/Logo.png') }}" alt="SDU Logo" class="mx-auto mb-1 w-[130px]">
                <h1 class="mb-1 whitespace-nowrap text-[0.95rem] font-black text-black sm:text-[1.35rem]">
                    SOCIAL DEVELOPMENT UNIT
                </h1>
                <p class="text-[0.7rem] font-semibold text-[#333]">
                    Staff Training and Management System
                </p>
                <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#EEF2FF] px-3 py-1 text-[10px] font-bold uppercase tracking-wide text-[#1A237E]">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    Super Admin Access
                </p>
            </div>

            @if ($errors->any())
                <p class="mb-4 rounded-md bg-red-50 px-3 py-2 text-xs font-medium text-red-700" role="alert">
                    {{ $errors->first() }}
                </p>
            @endif

            <form id="superadminLoginForm" class="space-y-[18px] text-left" method="POST" action="{{ route('superadmin.login.submit') }}" novalidate>
                @csrf
                <div>
                    <label for="password" class="mb-2 block text-[0.7rem] font-extrabold text-[#222]">PASSWORD:</label>
                    <div class="flex items-center rounded-lg border border-[#ccc] bg-[#EAEAEA] px-[15px] py-3">
                        <i data-lucide="lock" class="mr-3 h-[18px] w-[18px] shrink-0 text-[#555]"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter super admin password"
                            autocomplete="current-password"
                            required
                            class="w-full bg-transparent text-sm text-[#333] outline-none placeholder:text-gray-500"
                        >
                        <button type="button" id="togglePassword" aria-label="Show password" class="ml-3 text-[#555]">
                            <i data-lucide="eye-off" class="h-[18px] w-[18px]"></i>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="mt-[15px] w-full rounded-lg bg-[#1A237E] py-[14px] text-base font-bold text-white transition hover:bg-[#12185a] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/40 focus:ring-offset-2"
                >
                    Log In as Super Admin
                </button>
            </form>

            <div class="mt-[25px] text-sm text-[#444]">
                Regular user?
                <a href="{{ route('login') }}" class="font-bold text-[#1A237E] hover:underline">Go to login</a>
            </div>
        </div>
    </main>

    <script>
        if (window.lucide) lucide.createIcons();

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            this.innerHTML = isPassword
                ? '<i data-lucide="eye" class="h-[18px] w-[18px]"></i>'
                : '<i data-lucide="eye-off" class="h-[18px] w-[18px]"></i>';
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            if (window.lucide) lucide.createIcons();
        });

        const backgrounds = [
            "{{ asset('images/background/Background_img.png') }}",
            "{{ asset('images/background/Background_img1.png') }}",
            "{{ asset('images/background/Background_img2.png') }}",
            "{{ asset('images/background/Background_img3.png') }}",
            "{{ asset('images/background/Background_img4.png') }}",
            "{{ asset('images/background/Background_img5.png') }}"
        ];
        document.getElementById('superadminBackground').style.backgroundImage =
            `url('${backgrounds[Math.floor(Math.random() * backgrounds.length)]}')`;
    </script>
</body>
</html>
