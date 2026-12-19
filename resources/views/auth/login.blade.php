
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SDU-STMS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="min-h-screen">

    <main
        id="loginBackground"
        class="relative flex min-h-screen items-center justify-center
        bg-cover bg-center bg-no-repeat px-4 py-8 transition-all duration-500"
    >

        <!-- Purple Overlay -->
        <div class="absolute inset-0 bg-[#2F108D]/70"></div>

        <!-- Login Card -->
        <div class="relative z-10 w-full max-w-[440px] rounded-[20px]
                    bg-white px-8 py-10 text-center shadow-2xl sm:px-[45px]">

            <!-- Logo Section -->
            <div class="mb-8">
                <img
                    src="{{ asset('images/Logo.png') }}"
                    alt="SDU Logo"
                    class="mx-auto mb-1 w-[130px]"
                >

                <h1 class="mb-1 whitespace-nowrap text-[0.95rem] font-black text-black sm:text-[1.35rem]">
                    SOCIAL DEVELOPMENT UNIT
                </h1>

                <p class="text-[0.7rem] font-semibold text-[#333]">
                    Staff Training and Management System
                </p>
            </div>

            @if (session('status'))
                <p class="mb-4 rounded-md bg-green-50 px-3 py-2 text-xs font-medium text-green-700" role="status">
                    {{ session('status') }}
                </p>
            @endif

            @if ($errors->any())
                <p class="mb-4 rounded-md bg-red-50 px-3 py-2 text-xs font-medium text-red-700" role="alert">
                    {{ $errors->first() }}
                </p>
            @endif

            <!-- Login Form -->
            <form id="loginForm" class="space-y-[18px] text-left" method="POST" action="{{ route('login.submit') }}" novalidate>
                @csrf

                <!-- Email -->
                <div>
                    <label for="email"
                           class="mb-2 block text-[0.7rem] font-extrabold text-[#222]">
                        EMAIL:
                    </label>

                    <div id="email_wrapper"
                         class="flex items-center rounded-lg border border-[#ccc]
                                bg-[#EAEAEA] px-[15px] py-3">
                        <i data-lucide="mail"
                           class="mr-3 h-[18px] w-[18px] shrink-0 text-[#555]"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Type your email here"
                            autocomplete="email"
                            required
                            aria-describedby="email_error"
                            class="w-full bg-transparent text-sm text-[#333]
                                   outline-none placeholder:text-gray-500"
                        >
                    </div>

                    <p id="email_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password"
                           class="mb-2 block text-[0.7rem] font-extrabold text-[#222]">
                        PASSWORD:
                    </label>

                    <div id="password_wrapper"
                         class="flex items-center rounded-lg border border-[#ccc]
                                bg-[#EAEAEA] px-[15px] py-3">
                        <i data-lucide="lock"
                           class="mr-3 h-[18px] w-[18px] shrink-0 text-[#555]"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Type your password here"
                            autocomplete="current-password"
                            required
                            aria-describedby="password_error"
                            class="w-full bg-transparent text-sm text-[#333]
                                   outline-none placeholder:text-gray-500"
                        >

                        <button type="button"
                                id="togglePassword"
                                aria-label="Show password"
                                class="ml-3 text-[#555]">
                            <i data-lucide="eye-off"
                               class="h-[18px] w-[18px]"></i>
                        </button>
                    </div>

                    <p id="password_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <!-- Login Button -->
                <button
                    type="submit"
                    class="mt-[15px] w-full rounded-lg bg-[#1A237E]
                           py-[14px] text-base font-bold text-white
                           transition hover:bg-[#12185a]
                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/40
                           focus:ring-offset-2">
                    Login
                </button>

            </form>

            <p class="mt-3 text-[10px] leading-snug text-slate-500">
                Your personal data is protected under the Data Privacy Act of 2012 (RA 10173) and will only be used for SDU-STMS records.
            </p>

            <!-- Footer -->
            <div class="mt-[25px] text-sm text-[#444]">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="font-bold text-[#1A237E] hover:underline">
                    Register here!
                </a>
            </div>

        </div>
    </main>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            this.innerHTML = isPassword
                ? '<i data-lucide="eye" class="h-[18px] w-[18px]"></i>'
                : '<i data-lucide="eye-off" class="h-[18px] w-[18px]"></i>';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

            if (window.lucide) {
                lucide.createIcons();
            }
        });

        // Random background images
        const backgrounds = [
            "{{ asset('images/background/Background_img.png') }}",
            "{{ asset('images/background/Background_img1.png') }}",
            "{{ asset('images/background/Background_img2.png') }}",
            "{{ asset('images/background/Background_img3.png') }}", 
            "{{ asset('images/background/Background_img4.png') }}", 
            "{{ asset('images/background/Background_img5.png') }}" 

        ];

        // Selecting a random background
        const randomIndex = Math.floor(Math.random() * backgrounds.length);

        // Applying the selected background
        document.getElementById('loginBackground').style.backgroundImage =
            `url('${backgrounds[randomIndex]}')`;

        /* Front-end validation */
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');

        const fields = {
            email: {
                input: emailInput,
                wrapper: document.getElementById('email_wrapper'),
                error: document.getElementById('email_error'),
                validate: (value) => {
                    if (!value) return 'Please enter your email address.';
                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        return 'Please enter a valid email address.';
                    }
                    return '';
                }
            },
            password: {
                input: passwordInput,
                wrapper: document.getElementById('password_wrapper'),
                error: document.getElementById('password_error'),
                trim: false,
                validate: (value) => {
                    if (!value) return 'Please enter your password.';
                    if (value.length < 8) return 'Password must be at least 8 characters.';
                    return '';
                }
            }
        };

        const errorClasses = [
            'border-red-500',
            'ring-2',
            'ring-red-500/20'
        ];

        function setFieldState(field, message) {
            const { input, wrapper, error } = field;

            if (message) {
                error.textContent = message;
                error.classList.remove('hidden');
                wrapper.classList.add(...errorClasses);
                wrapper.classList.remove('border-[#ccc]');
                input.setAttribute('aria-invalid', 'true');
            } else {
                error.textContent = '';
                error.classList.add('hidden');
                wrapper.classList.remove(...errorClasses);
                wrapper.classList.add('border-[#ccc]');
                input.removeAttribute('aria-invalid');
            }
        }

        function validateField(field) {
            const rawValue = field.input.value;
            const value = field.trim === false ? rawValue : rawValue.trim();
            const message = field.validate(value);
            setFieldState(field, message);
            return !message;
        }

        Object.values(fields).forEach((field) => {
            field.input.addEventListener('blur', () => validateField(field));

            field.input.addEventListener('input', () => {
                if (field.error.textContent) {
                    validateField(field);
                }
            });

            field.input.addEventListener('change', () => {
                if (field.error.textContent) {
                    validateField(field);
                }
            });
        });

        form.addEventListener('submit', function (event) {
            let firstInvalid = null;

            Object.values(fields).forEach((field) => {
                const isValid = validateField(field);

                if (!isValid && !firstInvalid) {
                    firstInvalid = field.input;
                }
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
            }
        });
    </script>

</body>
</html>