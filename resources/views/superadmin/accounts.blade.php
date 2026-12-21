@extends('layouts.superadmin')

@section('title', 'Account Management | Super Admin')

@section('content')
    <main class="flex-1">
        <div class="rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h1 class="text-[24px] font-bold leading-tight text-[#1B2559]">Account Management</h1>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        View all user accounts and reset forgotten passwords.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF2FF] px-3 py-1 text-[10px] font-bold text-[#1A237E]">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                    Super Admin
                </span>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-4 py-3">
                    <p class="text-[22px] font-bold leading-none text-[#1B2559]">{{ $stats['total'] }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-slate-500">Total Accounts</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-4 py-3">
                    <p class="text-[22px] font-bold leading-none text-[#10B981]">{{ $stats['active'] }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-slate-500">Active Accounts</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-4 py-3">
                    <p class="text-[22px] font-bold leading-none text-[#F59E0B]">{{ $stats['pending'] }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-slate-500">Pending Approvals</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFC] px-4 py-3">
                    <p class="text-[22px] font-bold leading-none text-[#4318FF]">{{ $stats['director'] }}</p>
                    <p class="mt-1 text-[11px] font-semibold text-slate-500">Unit Directors</p>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <div class="relative min-w-[220px] flex-1 sm:max-w-sm">
                    <label for="accountSearch" class="sr-only">Search accounts</label>
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                    <input
                        type="search"
                        id="accountSearch"
                        placeholder="Search by name, email, role, or office..."
                        class="h-9 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-[12px] text-[#1B2559]
                               shadow-sm placeholder:text-slate-400 focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                    >
                </div>
                <p class="text-[11px] font-bold text-[#1B2559]"><span id="accountCount">{{ count($users) }}</span> account(s)</p>
            </div>

            <div class="mt-4 rounded-lg border border-red-200 bg-red-50/60 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-[13px] font-bold text-[#B91C1C]">Turnover: Remove Demo Data</h2>
                        <p class="mt-1 max-w-2xl text-[11px] leading-snug text-slate-600">
                            Deletes all demo users and training/assignment/partner/notification/history records while keeping offices, catalogs, and this Super Admin account.
                            Set <code class="rounded bg-white px-1 py-0.5 text-[10px] font-bold">SEED_DEMO_DATA=false</code> in Render so demo data is not re-seeded on restart.
                        </p>
                    </div>
                    <button
                        type="button"
                        id="purgeDemoDataButton"
                        class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#EF4444] px-3.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Remove Demo Data
                    </button>
                </div>
            </div>

            <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[860px] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                            <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Email</th>
                            <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                            <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Office</th>
                            <th class="px-3 py-2.5 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Status</th>
                            <th class="px-3 py-2.5 text-right text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                        </tr>
                    </thead>
                    <tbody id="accountsBody">
                        @forelse ($users as $account)
                            <tr
                                data-account-row
                                data-search="{{ strtolower($account->name.' '.$account->email.' '.($account->role).' '.($account->office?->code ?? '')) }}"
                                class="border-t border-slate-100 hover:bg-[#FAFBFF]"
                            >
                                <td class="px-3 py-3 text-[12px] font-bold text-[#1B2559]">{{ $account->name }}</td>
                                <td class="px-3 py-3 text-[11px] text-slate-600">{{ $account->email }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold
                                        @if ($account->role === 'unit_director') bg-[#EEF2FF] text-[#1A237E]
                                        @elseif ($account->role === 'office_head') bg-[#ECFDF5] text-[#047857]
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $account->role === 'unit_director' ? 'Unit Director' : ($account->role === 'office_head' ? 'Office Head' : 'Staff') }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-[11px] font-semibold text-[#1B2559]">{{ $account->office?->code ?? '—' }}</td>
                                <td class="px-3 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold
                                        @if ($account->status === 'active') bg-[#ECFDF5] text-[#047857]
                                        @elseif ($account->status === 'pending') bg-[#FEF3C7] text-[#92400E]
                                        @else bg-[#FEE2E2] text-[#B91C1C] @endif">
                                        {{ ucfirst($account->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-3 text-right">
                                    <button
                                        type="button"
                                        data-reset-password
                                        data-id="{{ $account->id }}"
                                        data-name="{{ $account->name }}"
                                        class="inline-flex h-8 items-center justify-center gap-1.5 rounded-lg bg-[#4318FF] px-3 text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]"
                                    >
                                        <i data-lucide="key-round" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        Change password
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-[12px] text-slate-500">No accounts found.</td>
                            </tr>
                        @endforelse
                        <tr id="accountsEmptyFilter" class="hidden">
                            <td colspan="6" class="px-4 py-10 text-center text-[12px] text-slate-500">No accounts match your search.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="passwordModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="passwordModalTitle">
        <div class="w-full max-w-md rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="passwordModalTitle" class="text-[18px] font-bold text-[#1B2559]">Change Password</h2>
                    <p class="mt-1 text-[11px] text-slate-500">Set a new password for <strong id="passwordTargetName" class="text-[#1B2559]"></strong>.</p>
                </div>
                <button type="button" data-password-close class="flex h-8 w-8 items-center justify-center rounded-lg text-[#1B2559] hover:bg-slate-100" aria-label="Close">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <form id="resetPasswordForm" class="mt-4 space-y-3">
                <div>
                    <label for="resetNewPassword" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">New password</label>
                    <input id="resetNewPassword" type="password" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px] text-[#1B2559] focus:border-[#4318FF] focus:outline-none focus:ring-2 focus:ring-[#4318FF]/20" placeholder="At least 8 characters">
                </div>
                <div>
                    <label for="resetConfirmPassword" class="mb-1 block text-[10px] font-bold uppercase tracking-wide text-slate-500">Confirm new password</label>
                    <input id="resetConfirmPassword" type="password" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px] text-[#1B2559] focus:border-[#4318FF] focus:outline-none focus:ring-2 focus:ring-[#4318FF]/20" placeholder="Re-enter new password">
                </div>
                <p id="resetPasswordError" class="hidden rounded-md bg-red-50 px-3 py-2 text-[11px] font-semibold text-red-700" role="alert"></p>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" data-password-close class="h-9 rounded-lg bg-[#707EAE] px-4 text-[11px] font-bold text-white hover:bg-[#5f6c99]">Cancel</button>
                    <button type="submit" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-[#10B981] px-4 text-[11px] font-bold text-white hover:bg-[#059669]">
                        <i data-lucide="save" class="h-4 w-4"></i>
                        Save password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="superadminToast" class="pointer-events-none fixed bottom-5 right-5 z-[90] hidden max-w-sm rounded-lg bg-[#1B2559] px-4 py-3 text-[12px] font-bold text-white shadow-lg" role="status"></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();

            const csrfToken = @json(csrf_token());
            const passwordUrlTemplate = @json(route('superadmin.accounts.password', ['user' => '__ID__']));
            const modal = document.getElementById('passwordModal');
            const form = document.getElementById('resetPasswordForm');
            const targetName = document.getElementById('passwordTargetName');
            const newPassword = document.getElementById('resetNewPassword');
            const confirmPassword = document.getElementById('resetConfirmPassword');
            const errorBox = document.getElementById('resetPasswordError');
            const toast = document.getElementById('superadminToast');
            let activeId = null;
            let toastTimer = null;

            const showToast = (message) => {
                if (!toast) return;
                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3500);
            };

            const setError = (message) => {
                if (!errorBox) return;
                errorBox.textContent = message || '';
                errorBox.classList.toggle('hidden', !message);
            };

            const openModal = (id, name) => {
                activeId = id;
                targetName.textContent = name;
                form.reset();
                setError('');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                newPassword.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                activeId = null;
            };

            document.querySelectorAll('[data-reset-password]').forEach((button) => {
                button.addEventListener('click', () => openModal(button.dataset.id, button.dataset.name));
            });

            modal.querySelectorAll('[data-password-close]').forEach((button) => button.addEventListener('click', closeModal));
            modal.addEventListener('click', (event) => {
                if (event.target === modal) closeModal();
            });

            form?.addEventListener('submit', async (event) => {
                event.preventDefault();
                setError('');

                if (newPassword.value !== confirmPassword.value) {
                    setError('The new passwords do not match.');
                    return;
                }

                if (newPassword.value.length < 8) {
                    setError('Password must be at least 8 characters.');
                    return;
                }

                try {
                    const response = await fetch(passwordUrlTemplate.replace('__ID__', activeId), {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            new_password: newPassword.value,
                            new_password_confirmation: confirmPassword.value,
                        }),
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        setError(Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to update password.');
                        return;
                    }

                    closeModal();
                    showToast(data.message || 'Password updated.');
                } catch (error) {
                    setError('Unable to update password.');
                }
            });

            document.getElementById('purgeDemoDataButton')?.addEventListener('click', async () => {
                if (!window.confirm('This will permanently delete all demo accounts and records (keeping offices, catalogs, and Super Admin). Continue?')) {
                    return;
                }

                try {
                    const response = await fetch(@json(route('superadmin.purge-demo-data')), {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to remove demo data.');
                        return;
                    }
                    showToast(data.message || 'Demo data removed.');
                    window.setTimeout(() => window.location.reload(), 900);
                } catch (error) {
                    showToast('Unable to remove demo data.');
                }
            });

            const search = document.getElementById('accountSearch');
            const rows = [...document.querySelectorAll('[data-account-row]')];
            const emptyFilter = document.getElementById('accountsEmptyFilter');
            const countLabel = document.getElementById('accountCount');

            search?.addEventListener('input', () => {
                const query = search.value.trim().toLowerCase();
                let visible = 0;
                rows.forEach((row) => {
                    const show = !query || row.dataset.search.includes(query);
                    row.classList.toggle('hidden', !show);
                    if (show) visible += 1;
                });
                if (countLabel) countLabel.textContent = String(visible);
                emptyFilter?.classList.toggle('hidden', visible !== 0);
            });
        });
    </script>
@endpush
