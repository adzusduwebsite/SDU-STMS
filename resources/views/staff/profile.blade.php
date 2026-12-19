@extends('layouts.staff')

@section('title', 'Profile | SDU-STMS')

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
                        Profile
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Manage your staff account, security, and notification preferences.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-2">
            <section aria-labelledby="contact-details-heading" class="rounded-xl border border-[#3b5891] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0F9D8A] text-white shadow-sm">
                        <i data-lucide="user-round" class="h-6 w-6" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="truncate text-[16px] font-bold leading-tight text-[#1B2559]">
                            {{ auth()->user()?->name ?? 'Staff Member' }}
                        </h2>
                        <p class="mt-1 text-[11px] leading-snug text-slate-500">
                            <span class="font-semibold text-[#1B2559]">Role:</span> Staff
                        </p>
                        <p class="text-[11px] leading-snug text-slate-500">
                            <span class="font-semibold text-[#1B2559]">Office:</span> {{ $officeCode }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 id="contact-details-heading" class="text-[14px] font-bold text-[#1B2559]">
                            Contact details
                        </h3>
                        <p id="profileEditHint" class="mt-0.5 text-[11px] text-slate-500">
                            Profile details are shown for reference.
                        </p>
                    </div>
                    <button
                        type="button"
                        id="editProfileButton"
                        aria-pressed="false"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-[#4318FF] px-3 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="pencil" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        <span id="editProfileButtonLabel">Edit</span>
                    </button>
                </div>

                <div class="mt-4 grid gap-3">
                    <div>
                        <label for="profileName" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Display name</label>
                        <input
                            id="profileName"
                            data-profile-field
                            type="text"
                            value="{{ auth()->user()?->name ?? '' }}"
                            placeholder="Not provided"
                            readonly
                            class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-[12px] text-[#1B2559]
                                   focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="profileEmail" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Email</label>
                        <input
                            id="profileEmail"
                            data-profile-field
                            type="email"
                            value="{{ auth()->user()?->email ?? '' }}"
                            placeholder="Not provided"
                            readonly
                            class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-[12px] text-[#1B2559]
                                   focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="profilePhone" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Contact number</label>
                        <input
                            id="profilePhone"
                            data-profile-field
                            type="tel"
                            value="{{ $contactNumber }}"
                            placeholder="Not provided"
                            readonly
                            class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-[12px] text-[#1B2559]
                                   focus:outline-none"
                        >
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="employmentStatus" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Employment status</label>
                            <select
                                id="employmentStatus"
                                data-profile-field
                                disabled
                                class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] text-slate-500"
                            >
                                <option value="">Select employment status</option>
                                <option value="regular-permanent" @selected(in_array($user->employment_status ?? '', ['Regular', 'regular-permanent'], true))>Regular or Permanent Employment</option>
                                <option value="probationary" @selected(($user->employment_status ?? '') === 'probationary')>Probationary Employment</option>
                                <option value="contractual-fixed-term" @selected(($user->employment_status ?? '') === 'contractual-fixed-term')>Contractual and Fixed-Term Employment</option>
                            </select>
                        </div>
                        <div>
                            <label for="jobFunction" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Job function</label>
                            <select
                                id="jobFunction"
                                data-profile-field
                                disabled
                                class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-2 text-[11px] text-slate-500"
                            >
                                <option value="">Select job function</option>
                                <option value="unit-director" @selected(in_array($user->job_function ?? '', ['Unit Director', 'unit-director'], true))>Unit Director</option>
                                <option value="director-office-head" @selected(in_array($user->job_function ?? '', ['Office Head', 'Director/Office Head', 'director-office-head'], true))>Director/Office Head</option>
                                <option value="program-officer" @selected(in_array($user->job_function ?? '', ['Staff', 'Program Officer', 'program-officer'], true))>Program Officer</option>
                                <option value="admin-officer" @selected(($user->job_function ?? '') === 'admin-officer')>Admin Officer</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <section aria-labelledby="change-password-heading" class="rounded-xl border border-[#3b5891] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="shield-check" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 id="change-password-heading" class="text-[16px] font-bold leading-tight text-[#1B2559]">
                            Change password
                        </h2>
                        <p class="mt-1 text-[11px] leading-snug text-slate-500">
                            Update your account password to keep your account secure.
                        </p>
                    </div>
                </div>

                <form id="passwordForm" class="mt-5 space-y-3">
                    <div>
                        <label for="currentPassword" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Current password</label>
                        <input
                            id="currentPassword"
                            name="currentPassword"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter current password"
                            class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-[#1B2559]
                                   placeholder:text-slate-400 focus:border-[#4318FF] focus:outline-none
                                   focus:ring-2 focus:ring-[#4318FF]/10"
                        >
                    </div>
                    <div>
                        <label for="newPassword" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">New password</label>
                        <input
                            id="newPassword"
                            name="newPassword"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Enter new password"
                            class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-[#1B2559]
                                   placeholder:text-slate-400 focus:border-[#4318FF] focus:outline-none
                                   focus:ring-2 focus:ring-[#4318FF]/10"
                        >
                    </div>
                    <div>
                        <label for="confirmPassword" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Confirm new password</label>
                        <input
                            id="confirmPassword"
                            name="confirmPassword"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Confirm new password"
                            class="h-9 w-full rounded-lg border border-slate-200 bg-white px-3 text-[12px] text-[#1B2559]
                                   placeholder:text-slate-400 focus:border-[#4318FF] focus:outline-none
                                   focus:ring-2 focus:ring-[#4318FF]/10"
                        >
                    </div>

                    <p id="passwordFormMessage" class="hidden text-[11px] font-semibold text-[#1B2559]" role="status" aria-live="polite"></p>

                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                        <button
                            type="button"
                            id="openNotificationPreferencesButton"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#4318FF] px-3 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                        >
                            <i data-lucide="bell" class="h-4 w-4" aria-hidden="true"></i>
                            Notification preferences
                        </button>
                        <button
                            type="submit"
                            class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#10B981] px-3 text-[11px]
                                   font-bold text-white shadow-sm transition hover:bg-[#059669]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="key-round" class="h-4 w-4" aria-hidden="true"></i>
                            Update password
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <section aria-labelledby="profile-competencies-heading" class="mt-4 rounded-xl border border-[#3b5891] bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#E6F7F5] text-[#0F9D8A]">
                        <i data-lucide="layers-3" class="h-5 w-5" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h2 id="profile-competencies-heading" class="text-[14px] font-bold text-[#1B2559]">
                            My Competencies &amp; Knowledge
                        </h2>
                        <p class="mt-1 text-[11px] text-slate-500">
                            Your mapped competencies and knowledge areas, with the trainings that used each (view only).
                        </p>
                    </div>
                </div>
                <a
                    href="{{ route('staff.my-competencies') }}"
                    class="inline-flex h-8 shrink-0 items-center gap-1 rounded-lg px-2 text-[11px] font-bold text-[#4318FF]
                           transition hover:bg-[#EEF2FF] focus:outline-none focus-visible:ring-2
                           focus-visible:ring-[#4318FF]/30"
                >
                    View all
                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <h3 class="text-[11px] font-bold text-[#1B2559]">Competencies</h3>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @forelse ($competencyTags ?? [] as $tag)
                            <span class="rounded-full bg-[#10B981] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $tag }}</span>
                        @empty
                            <p class="mt-1 text-[11px] text-slate-500">No competency tags yet.</p>
                        @endforelse
                    </div>
                </div>
                <div>
                    <h3 class="text-[11px] font-bold text-[#1B2559]">Knowledge areas</h3>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @forelse ($knowledgeTags ?? [] as $tag)
                            <span class="rounded-full bg-[#4318FF] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $tag }}</span>
                        @empty
                            <p class="mt-1 text-[11px] text-slate-500">No knowledge-area tags yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div
        id="notificationPreferencesModal"
        class="fixed inset-0 z-50 hidden grid place-items-center overflow-y-auto bg-black/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="notificationPreferencesTitle"
        aria-hidden="true"
    >
        <div class="w-full max-w-sm rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="bell-ring" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="notificationPreferencesTitle" class="text-[16px] font-bold leading-tight text-[#111827]">
                        Notification preferences
                    </h2>
                </div>
                <button
                    type="button"
                    data-notification-close
                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-[#1B2559]
                           transition hover:bg-slate-100 focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    aria-label="Close notification preferences"
                >
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                </button>
            </div>

            <form id="notificationPreferencesForm" class="mt-4">
                <label class="flex cursor-pointer items-start gap-2 border-b border-slate-100 py-2 text-[11px] leading-snug text-[#1B2559]">
                    <input
                        id="emailAlertsPreference"
                        type="checkbox"
                        class="mt-0.5 h-3.5 w-3.5 shrink-0 accent-[#0F9D8A]"
                        @checked($user->notify_email ?? true)
                    >
                    <span>Email alerts for training updates and approvals</span>
                </label>

                <label class="flex cursor-pointer items-start gap-2 border-b border-slate-100 py-2 text-[11px] leading-snug text-[#1B2559]">
                    <input
                        id="inAppAlertsPreference"
                        type="checkbox"
                        class="mt-0.5 h-3.5 w-3.5 shrink-0 accent-[#0F9D8A]"
                        @checked($user->notify_system ?? true)
                    >
                    <span>In-app alerts on dashboard and trainings pages</span>
                </label>

                <p id="notificationPreferencesMessage" class="hidden mt-2 text-[11px] font-semibold text-[#1B2559]" role="status" aria-live="polite"></p>

                <div class="mt-3 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex h-8 items-center gap-1.5 rounded-md bg-[#10B981] px-3 text-[11px]
                               font-bold text-white transition hover:bg-[#059669]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="save" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Save preferences
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordForm = document.getElementById('passwordForm');
            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            const message = document.getElementById('passwordFormMessage');
            const preferencesModal = document.getElementById('notificationPreferencesModal');
            const preferencesOpenButton = document.getElementById('openNotificationPreferencesButton');
            const preferencesForm = document.getElementById('notificationPreferencesForm');
            const emailAlerts = document.getElementById('emailAlertsPreference');
            const inAppAlerts = document.getElementById('inAppAlertsPreference');
            const preferencesMessage = document.getElementById('notificationPreferencesMessage');
            const preferencesCloseButtons = preferencesModal?.querySelectorAll('[data-notification-close]') ?? [];
            const preferencesStorageKey = 'sdu-stms.notification-preferences';
            let preferencesOpener = null;
            const editProfileButton = document.getElementById('editProfileButton');
            const editProfileButtonLabel = document.getElementById('editProfileButtonLabel');
            const profileEditHint = document.getElementById('profileEditHint');
            const profileFields = [...document.querySelectorAll('[data-profile-field]')];
            let profileEditing = false;
            const csrfToken = @json(csrf_token());
            const profileUpdateUrl = @json(route('profile.update'));
            const passwordUrl = @json(route('profile.password'));
            const preferencesUrl = @json(route('profile.preferences'));

            const closePreferencesModal = () => {
                if (!preferencesModal) return;

                preferencesModal.classList.add('hidden');
                preferencesModal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                preferencesOpener?.focus();
            };

            editProfileButton?.addEventListener('click', async () => {
                profileEditing = !profileEditing;
                editProfileButton.setAttribute('aria-pressed', String(profileEditing));
                editProfileButtonLabel.textContent = profileEditing ? 'Done' : 'Edit';
                profileEditHint.textContent = profileEditing
                    ? 'Edit your details, then click Done to save.'
                    : 'Changes are saved to your account.';

                profileFields.forEach((field) => {
                    if (field instanceof HTMLSelectElement) {
                        field.disabled = !profileEditing;
                    } else if (field instanceof HTMLInputElement) {
                        field.readOnly = !profileEditing;
                    }

                    field.classList.toggle('bg-white', profileEditing);
                    field.classList.toggle('bg-slate-50', !profileEditing);
                    field.classList.toggle('text-slate-500', !profileEditing && field instanceof HTMLSelectElement);
                    field.classList.toggle('text-[#1B2559]', profileEditing && field instanceof HTMLSelectElement);
                });

                if (!profileEditing) {
                    const payload = {
                        name: document.getElementById('profileName')?.value.trim(),
                        email: document.getElementById('profileEmail')?.value.trim(),
                        contact_number: document.getElementById('profilePhone')?.value.trim() || null,
                        employment_status: document.getElementById('employmentStatus')?.value || null,
                        job_function: document.getElementById('jobFunction')?.value || null,
                    };

                    try {
                        const response = await fetch(profileUpdateUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify(payload),
                        });
                        const data = await response.json().catch(() => ({}));
                        profileEditHint.textContent = response.ok
                            ? (data.message || 'Profile details saved.')
                            : (Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to save profile details.');
                    } catch (error) {
                        profileEditHint.textContent = 'Unable to save profile details.';
                    }
                }
            });

            passwordForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!newPassword || !confirmPassword || !message) {
                    return;
                }

                if (newPassword.value !== confirmPassword.value) {
                    message.textContent = 'The new passwords do not match.';
                    message.classList.remove('hidden');
                    return;
                }

                try {
                    const response = await fetch(passwordUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            currentPassword: document.getElementById('currentPassword')?.value ?? '',
                            newPassword: newPassword.value,
                            confirmPassword: confirmPassword.value,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    message.textContent = response.ok
                        ? (data.message || 'Your password has been updated.')
                        : (Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to update password.');
                    message.classList.remove('hidden');
                    if (response.ok) passwordForm.reset();
                } catch (error) {
                    message.textContent = 'Unable to update password.';
                    message.classList.remove('hidden');
                }
            });

            preferencesOpenButton?.addEventListener('click', () => {
                if (!preferencesModal) return;

                preferencesOpener = preferencesOpenButton;
                preferencesModal.classList.remove('hidden');
                preferencesModal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                preferencesModal.querySelector('[data-notification-close]')?.focus();
            });

            preferencesCloseButtons.forEach((button) => {
                button.addEventListener('click', closePreferencesModal);
            });

            preferencesModal?.addEventListener('click', (event) => {
                if (event.target === preferencesModal) {
                    closePreferencesModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && preferencesModal && !preferencesModal.classList.contains('hidden')) {
                    closePreferencesModal();
                }
            });

            preferencesForm?.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (!emailAlerts || !inAppAlerts || !preferencesMessage) {
                    return;
                }

                try {
                    const response = await fetch(preferencesUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            email_alerts: emailAlerts.checked,
                            in_app_alerts: inAppAlerts.checked,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    preferencesMessage.textContent = response.ok
                        ? (data.message || 'Preferences saved.')
                        : (Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to save preferences.');
                } catch {
                    preferencesMessage.textContent = 'Unable to save preferences.';
                }

                preferencesMessage.classList.remove('hidden');
            });
        });
    </script>
@endpush