@auth
    <div id="notificationsModal" class="fixed inset-0 z-[80] hidden items-center justify-center overflow-y-auto bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="notificationsModalTitle">
        <div class="my-auto w-full max-w-2xl rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]">
                        <i data-lucide="bell" class="h-4 w-4" aria-hidden="true"></i>
                    </span>
                    <h2 id="notificationsModalTitle" class="text-[18px] font-bold text-[#1B2559]">Notifications</h2>
                </div>
                <button type="button" data-notifications-close class="flex h-9 w-9 items-center justify-center rounded-lg text-[#1B2559] transition hover:bg-slate-100" aria-label="Close notifications">
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                </button>
            </div>
            <div id="notificationsList" class="mt-4 max-h-[65vh] space-y-2 overflow-y-auto pr-1">
                <p class="py-6 text-center text-[12px] text-slate-500">Loading notifications...</p>
            </div>
        </div>
    </div>

    @if (session('status'))
        <div id="globalFlashToast" class="fixed bottom-5 right-5 z-[90] max-w-sm rounded-lg bg-[#10B981] px-4 py-3 text-[12px] font-bold text-white shadow-lg" role="status">
            {{ session('status') }}
        </div>
        <script>
            setTimeout(() => document.getElementById('globalFlashToast')?.remove(), 4500);
        </script>
    @endif

    <script>
        (() => {
            const modal = document.getElementById('notificationsModal');
            const list = document.getElementById('notificationsList');
            if (!modal || !list) return;

            const close = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            const open = async () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                list.innerHTML = '<p class="py-6 text-center text-[12px] text-slate-500">Loading notifications...</p>';

                try {
                    const response = await fetch(@json(route('notifications.index')), {
                        headers: { 'Accept': 'application/json' },
                    });
                    const data = await response.json();
                    const items = data.notifications ?? [];

                    if (!items.length) {
                        list.innerHTML = '<p class="py-8 text-center text-[12px] text-slate-500">No notifications yet.</p>';
                        return;
                    }

                    list.innerHTML = items.map((item) => `
                        <article class="rounded-lg border border-slate-200 px-3 py-2.5">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <p class="text-[12px] font-bold text-[#1B2559]">${String(item.title ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}</p>
                                <span class="text-[10px] font-semibold text-slate-400">${String(item.created_at ?? '')}</span>
                            </div>
                            <p class="mt-1 text-[11px] leading-snug text-slate-600">${String(item.message ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}</p>
                            <p class="mt-1 text-[10px] font-semibold text-slate-400">From: ${String(item.sender ?? 'System').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}</p>
                        </article>
                    `).join('');
                } catch (error) {
                    list.innerHTML = '<p class="py-8 text-center text-[12px] text-red-600">Unable to load notifications.</p>';
                }
            };

            document.querySelectorAll('button[aria-label="Notifications"]').forEach((button) => {
                if (button.dataset.notificationsBound === '1') return;
                button.dataset.notificationsBound = '1';
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    open();
                });
            });

            modal.querySelectorAll('[data-notifications-close]').forEach((button) => button.addEventListener('click', close));
            modal.addEventListener('click', (event) => {
                if (event.target === modal) close();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) close();
            });
        })();
    </script>
@endauth
