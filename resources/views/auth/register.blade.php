<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SDU-STMS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="min-h-screen">

    <main
        id="registerBackground"
        class="relative flex min-h-screen items-center justify-center
        bg-[#2F108D] bg-cover bg-center bg-no-repeat px-4 py-8
        transition-all duration-500"
    >

        <!-- Purple Overlay -->
        <div class="absolute inset-0 bg-[#2F108D]/70"></div>

        <!-- Registration Card -->
        <div class="relative z-10 w-full max-w-[440px] rounded-[16px]
                    bg-white px-8 py-8 text-center shadow-2xl sm:px-10 sm:py-9">

            <!-- Logo Section -->
            <div class="mb-7">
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

            @if ($errors->any())
                <p class="mb-4 rounded-md bg-red-50 px-3 py-2 text-xs font-medium text-red-700" role="alert">
                    {{ $errors->first() }}
                </p>
            @endif

            <!-- Registration Form -->
            <form id="registerForm" class="space-y-4 text-left" method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="full_name"
                           class="mb-2 block text-[0.7rem] font-extrabold tracking-wide text-[#222]">
                        FULL NAME:
                    </label>

                    <div id="full_name_wrapper"
                         class="flex items-center rounded-md border border-[#ccc]
                                bg-[#EAEAEA] px-3.5 py-2.5 transition
                                focus-within:border-[#1A237E] focus-within:ring-2
                                focus-within:ring-[#1A237E]/20">
                        <i data-lucide="user"
                           class="mr-3 h-4 w-4 shrink-0 text-[#555]"></i>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            placeholder="Your full name"
                            autocomplete="name"
                            aria-describedby="full_name_error"
                            class="w-full min-w-0 bg-transparent text-sm text-[#333]
                                   outline-none placeholder:text-gray-500"
                        >
                    </div>

                    <p id="full_name_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <!-- Email -->
                <div>
                    <label for="email"
                           class="mb-2 block text-[0.7rem] font-extrabold tracking-wide text-[#222]">
                        EMAIL:
                    </label>

                    <div id="email_wrapper"
                         class="flex items-center rounded-md border border-[#ccc]
                                bg-[#EAEAEA] px-3.5 py-2.5 transition
                                focus-within:border-[#1A237E] focus-within:ring-2
                                focus-within:ring-[#1A237E]/20">
                        <i data-lucide="mail"
                           class="mr-3 h-4 w-4 shrink-0 text-[#555]"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Your institutional email"
                            autocomplete="email"
                            aria-describedby="email_error"
                            class="w-full min-w-0 bg-transparent text-sm text-[#333]
                                   outline-none placeholder:text-gray-500"
                        >
                    </div>

                    <p id="email_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <!-- Password -->
                <div>
                    <label for="password"
                           class="mb-2 block text-[0.7rem] font-extrabold tracking-wide text-[#222]">
                        PASSWORD:
                    </label>

                    <div id="password_wrapper"
                         class="flex items-center rounded-md border border-[#ccc]
                                bg-[#EAEAEA] px-3.5 py-2.5 transition
                                focus-within:border-[#1A237E] focus-within:ring-2
                                focus-within:ring-[#1A237E]/20">
                        <i data-lucide="lock"
                           class="mr-3 h-4 w-4 shrink-0 text-[#555]"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password"
                            autocomplete="new-password"
                            aria-describedby="password_error"
                            class="w-full min-w-0 bg-transparent text-sm text-[#333]
                                   outline-none placeholder:text-gray-500"
                        >

                        <button type="button"
                                id="togglePassword"
                                aria-label="Show password"
                                class="ml-3 shrink-0 text-[#555] transition hover:text-[#1A237E]">
                            <i data-lucide="eye-off" class="h-4 w-4"></i>
                        </button>
                    </div>

                    <p id="password_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <!-- Office -->
                <div>
                    <label for="office"
                           class="mb-2 block text-[0.7rem] font-extrabold tracking-wide text-[#222]">
                        OFFICE:
                    </label>

                    <div id="office_wrapper"
                         class="relative flex items-center rounded-md border border-[#ccc]
                                bg-[#EAEAEA] px-3.5 py-2.5 transition
                                focus-within:border-[#1A237E] focus-within:ring-2
                                focus-within:ring-[#1A237E]/20">
                        <i data-lucide="briefcase"
                           class="mr-3 h-4 w-4 shrink-0 text-[#555]"></i>

                        <select
                            id="office"
                            name="office"
                            required
                            aria-describedby="office_error"
                            class="w-full min-w-0 cursor-pointer appearance-none bg-transparent
                                   pr-6 text-sm text-[#333] outline-none invalid:text-gray-500"
                        >
                            <option value="" disabled selected>Select your office</option>
                            @foreach ($offices as $officeOption)
                                <option value="{{ $officeOption->code }}">{{ $officeOption->code }} — {{ $officeOption->name }}</option>
                            @endforeach
                        </select>

                        <i data-lucide="chevron-down"
                           class="pointer-events-none absolute right-3.5 h-4 w-4 text-[#555]"></i>
                    </div>

                    <p id="office_error" role="alert"
                       class="mt-1.5 hidden text-xs font-medium text-red-600"></p>
                </div>

                <p class="rounded-md bg-slate-50 px-3 py-2 text-[10px] leading-snug text-slate-600">
                    By registering, you consent to the processing of your personal data under the Data Privacy Act of 2012 (RA 10173) for SDU-STMS account management.
                </p>

                <!-- Sign Up Button -->
                <button
                    type="submit"
                    class="mt-2 w-full rounded-lg bg-[#1A237E]
                           py-[14px] text-base font-bold text-white
                           transition hover:bg-[#12185a]
                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/40
                           focus:ring-offset-2">
                    Sign up
                </button>

                <!-- Success (frontend only) -->
                <p id="form_success" role="status"
                   class="hidden rounded-md bg-green-50 px-3 py-2 text-center
                          text-xs font-medium text-green-700">
                    Registration submitted successfully! Please wait for administrator approval.
                </p>
            </form>

            <!-- Footer -->
            <div class="mt-3 text-sm text-[#444]">
                Already have an account?

                <a href="{{ route('login') }}"
                   class="font-bold text-[#1A237E] hover:underline">
                    Log in
                </a>
            </div>

        </div>
    </main>

    <script>
        lucide.createIcons();

        const passwordInput = document.getElementById('password');

        /* Show / hide password fields */
        function setupPasswordToggle(buttonId, input) {
            const button = document.getElementById(buttonId);

            button.addEventListener('click', function () {
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                this.innerHTML = isPassword
                    ? '<i data-lucide="eye" class="h-4 w-4"></i>'
                    : '<i data-lucide="eye-off" class="h-4 w-4"></i>';

                this.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );

                lucide.createIcons();
            });
        }

        setupPasswordToggle('togglePassword', passwordInput);

        /* Random background images (same as the login page) */
        const backgrounds = [
            "{{ asset('images/background/Background_img.png') }}",
            "{{ asset('images/background/Background_img1.png') }}",
            "{{ asset('images/background/Background_img2.png') }}",
            "{{ asset('images/background/Background_img3.png') }}",
            "{{ asset('images/background/Background_img4.png') }}", 
            "{{ asset('images/background/Background_img5.png') }}" 
        ];

        const randomIndex = Math.floor(Math.random() * backgrounds.length);

        document.getElementById('registerBackground').style.backgroundImage =
            `url('${backgrounds[randomIndex]}')`;

        /* Front-end validation */
        const form = document.getElementById('registerForm');
        const fullName = document.getElementById('full_name');
        const email = document.getElementById('email');
        const office = document.getElementById('office');
        const loginUrl = @json(route('login'));

        function getSuccessMessage(formElement, text) {
            let message = document.getElementById('form_success');

            if (!message) {
                message = document.createElement('p');
                message.id = 'form_success';
                message.setAttribute('role', 'status');
                message.className = 'hidden rounded-md bg-green-50 px-3 py-2 text-center text-xs font-medium text-green-700';
                message.textContent = text;
                formElement.appendChild(message);
            }

            return message;
        }

        const successMessage = getSuccessMessage(
            form,
            "Registration submitted successfully! Please wait for administrator approval."
        );

        const allowedOffices = Array.from(office.options)
            .slice(1)
            .map((option) => option.value);

        const fields = {
            full_name: {
                input: fullName,
                wrapper: document.getElementById('full_name_wrapper'),
                error: document.getElementById('full_name_error'),
                validate: (value) => {
                    if (!value) return 'Please enter your full name.';
                    return '';
                }
            },
            email: {
                input: email,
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
                    if (!value) return 'Please create a password.';
                    if (value.length < 8) return 'Password must be at least 8 characters.';
                    return '';
                }
            },
            office: {
                input: office,
                wrapper: document.getElementById('office_wrapper'),
                error: document.getElementById('office_error'),
                validate: (value) => {
                    if (!value) return 'Please select your office.';
                    if (!allowedOffices.includes(value)) return 'Please select a valid office.';
                    return '';
                }
            }
        };

        const errorClasses = [
            'border-red-500',
            'ring-2',
            'ring-red-500/20',
            'focus-within:border-red-500!',
            'focus-within:ring-red-500/20!'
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
                successMessage.classList.add('hidden');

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

        function resetPasswordToggle() {
            const button = document.getElementById('togglePassword');

            passwordInput.type = 'password';
            button.innerHTML = '<i data-lucide="eye-off" class="h-4 w-4"></i>';
            button.setAttribute('aria-label', 'Show password');

            lucide.createIcons();
        }

        form.addEventListener('submit', function (event) {
            successMessage.classList.add('hidden');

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
