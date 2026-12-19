@extends('layouts.unit-director')

@php
    if (false) {
    $partnerTypes = [
        'Local Government',
        'National Government',
        'Academic Institution',
        'NGO',
        'Humanitarian',
        'Private Sector',
        'Other',
    ];

    // Frontend preview data only. Expiry dates are relative to today so the status labels stay meaningful.
    $partners = [
        [
            'id' => 1,
            'name' => 'Zamboanga City Disaster Risk Reduction Office',
            'type' => 'Local Government',
            'contact_name' => 'Engr. Maria L. Santos',
            'contact_email' => 'm.santos@zamboanga.gov.ph',
            'documents' => ['MOU_ZCDRRMO_2025.pdf'],
            'expires' => now()->subDays(95)->toDateString(),
        ],
        [
            'id' => 2,
            'name' => 'PeaceBuilders Community, Inc.',
            'type' => 'NGO',
            'contact_name' => 'Rev. Daniel R. Abubakar',
            'contact_email' => 'd.abubakar@peacebuilders.org',
            'documents' => ['MOU_PeaceBuilders_2024.pdf'],
            'expires' => now()->subDays(210)->toDateString(),
        ],
        [
            'id' => 3,
            'name' => 'Western Mindanao State University — Extension Office',
            'type' => 'Academic Institution',
            'contact_name' => 'Dr. Helen C. Rivera',
            'contact_email' => 'h.rivera@wmsu.edu.ph',
            'documents' => ['MOU_WMSU_Extension_2025.pdf'],
            'expires' => now()->addDays(56)->toDateString(),
        ],
        [
            'id' => 4,
            'name' => 'Philippine Red Cross — Zamboanga Chapter',
            'type' => 'Humanitarian',
            'contact_name' => 'Mr. Jose A. Lim',
            'contact_email' => 'j.lim@redcross.org.ph',
            'documents' => ['MOU_PRC_Zamboanga_2025.pdf'],
            'expires' => now()->subDays(30)->toDateString(),
        ],
        [
            'id' => 5,
            'name' => 'Department of Social Welfare and Development — FO IX',
            'type' => 'National Government',
            'contact_name' => 'Ms. Ana Belinda T. Gomez',
            'contact_email' => 'ab.gomez@dswd.gov.ph',
            'documents' => ['MOU_DSWD_FO9_2024.pdf'],
            'expires' => now()->subDays(260)->toDateString(),
        ],
    ];
    }
@endphp

@section('title', 'Partner Organizations | SDU-STMS')

@push('styles')
    @vite('resources/css/unit-director/partners.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1 lg:pr-56">
                <x-unit-director-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Partner Organizations
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Track partner institutions, MOU files, and contribution summaries.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <section aria-labelledby="partners-heading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="pt-card-head">
                    <div>
                        <h2 id="partners-heading" class="pt-card-title">Partner directory</h2>
                        <p class="pt-card-sub">
                            Add or edit partners.
                        </p>
                    </div>

                    <button
                        type="button"
                        id="addPartnerButton"
                        aria-haspopup="dialog"
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                        Add Partner
                    </button>
                </div>

                <!-- Status quick filters -->
                <div class="pt-tabs" role="group" aria-label="Filter by MOA/MOU status">
                    <button type="button" class="pt-tab" data-status-tab="all" aria-pressed="true">
                        All <span class="pt-tab-count" data-count="all">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="active" aria-pressed="false">
                        <span class="pt-dot pt-dot--active" aria-hidden="true"></span> Active
                        <span class="pt-tab-count" data-count="active">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="expiring" aria-pressed="false">
                        <span class="pt-dot pt-dot--expiring" aria-hidden="true"></span> Expiring soon
                        <span class="pt-tab-count" data-count="expiring">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="expired" aria-pressed="false">
                        <span class="pt-dot pt-dot--expired" aria-hidden="true"></span> Expired
                        <span class="pt-tab-count" data-count="expired">0</span>
                    </button>
                </div>

                <!-- Search and type filter -->
                <div class="pt-toolbar">
                    <div class="pt-search">
                        <label for="partnerSearch" class="sr-only">Search partners</label>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input
                            type="search"
                            id="partnerSearch"
                            class="pt-input"
                            placeholder="Search by organization, contact, or document..."
                            autocomplete="off"
                        >
                    </div>

                    <div class="pt-select-wrap">
                        <label for="partnerTypeFilter" class="sr-only">Filter by type</label>
                        <select id="partnerTypeFilter" class="pt-select">
                            <option value="">All types</option>
                            @foreach ($partnerTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>

                    <button type="button" id="partnerClearFilters" class="pt-link-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        Clear filters
                    </button>
                </div>

                <p id="partnerCount" class="pt-meta" role="status" aria-live="polite"></p>

                <!-- Table -->
                <div class="pt-scroll" tabindex="0" role="region" aria-label="Partner organizations table">
                    <table class="pt-table">
                        <thead>
                            <tr>
                                <th scope="col" aria-sort="none" data-sort-th="name" style="width: 30%">
                                    <button type="button" class="pt-sort" data-sort="name">
                                        Organization
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></svg>
                                    </button>
                                </th>
                                <th scope="col" style="width: 12%">Type</th>
                                <th scope="col" style="width: 20%">Contact</th>
                                <th scope="col" style="width: 20%">MOA/MOU and related documents</th>
                                <th scope="col" aria-sort="none" data-sort-th="expires" style="width: 12%">
                                    <button type="button" class="pt-sort" data-sort="expires">
                                        Expiry
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></svg>
                                    </button>
                                </th>
                                <th scope="col" style="width: 6%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="partnerBody"></tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <script type="application/json" id="partnerData">{!! json_encode($partners, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <!-- View partner modal -->
    <div
        id="partnerViewModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="pt-center">
            <section class="pt-panel pt-panel--view" role="dialog" aria-modal="true" aria-labelledby="partnerViewTitle" tabindex="-1">
                <div class="pt-body">
                    <div class="pt-modal-head">
                        <div style="min-width:0">
                            <h2 id="partnerViewTitle" class="pt-modal-title"></h2>
                            <div class="pt-chips">
                                <span id="partnerViewType" class="pt-chip"></span>
                                <span id="partnerViewBadge"></span>
                            </div>
                        </div>
                        <button type="button" class="pt-close" data-view-close aria-label="Close partner details">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div id="partnerViewNotice"></div>

                    <div class="pt-section">
                        <h3 class="pt-section-title">Contact person</h3>
                        <div class="pt-box">
                            <p id="partnerViewContact" class="pt-box-name"></p>
                            <a id="partnerViewEmail" class="pt-box-mail" href="#"></a>
                        </div>
                    </div>

                    <div class="pt-section">
                        <h3 class="pt-section-title">MOA/MOU and related documents</h3>
                        <ul id="partnerViewDocs" class="pt-doc-list"></ul>
                    </div>

                    <div id="partnerViewConfirm" class="pt-confirm" hidden>
                        <p id="partnerViewConfirmText"></p>
                        <div class="pt-confirm-actions">
                            <button type="button" class="pt-btn pt-btn--danger" id="partnerConfirmRemove">Remove partner</button>
                            <button type="button" class="pt-btn pt-btn--ghost" id="partnerCancelRemove">Keep partner</button>
                        </div>
                    </div>

                    <div class="pt-foot" id="partnerViewFoot">
                        <button type="button" class="pt-btn pt-btn--danger-ghost" id="partnerRemoveButton">Remove</button>
                        <div class="pt-foot-right">
                            <button type="button" class="pt-btn pt-btn--ghost" data-view-close>Close</button>
                            <button type="button" class="pt-btn pt-btn--primary" id="partnerEditButton">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                Edit partner
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Add / edit partner modal -->
    <div
        id="partnerFormModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="pt-center">
            <section class="pt-panel pt-panel--form" role="dialog" aria-modal="true" aria-labelledby="partnerFormTitle" tabindex="-1">
                <form id="partnerForm" class="pt-body" novalidate>
                    <div class="pt-modal-head">
                        <div style="min-width:0">
                            <h2 id="partnerFormTitle" class="pt-modal-title">Add partner</h2>
                            <p class="pt-modal-sub">Fields marked <span class="pt-req">*</span> are required. This is a frontend preview; nothing is saved to the database yet.</p>
                        </div>
                        <button type="button" class="pt-close" data-form-close aria-label="Close partner form">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="pt-form-grid">
                        <div class="pt-field pt-field--full">
                            <label class="pt-label" for="fieldName">Organization name <span class="pt-req">*</span></label>
                            <input type="text" id="fieldName" class="pt-input" autocomplete="off" placeholder="e.g. Zamboanga City Health Office">
                            <p class="pt-error" data-error-for="fieldName" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldType">Type <span class="pt-req">*</span></label>
                            <div class="pt-select-wrap" style="width:100%">
                                <select id="fieldType" class="pt-select">
                                    <option value="">Select a type</option>
                                    @foreach ($partnerTypes as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <p class="pt-error" data-error-for="fieldType" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldOffice">Lead implementing office <span class="pt-req">*</span></label>
                            <div class="pt-select-wrap" style="width:100%">
                                <select id="fieldOffice" class="pt-select">
                                    <option value="">Select an office</option>
                                    @foreach ($offices ?? [] as $officeOption)
                                        <option value="{{ $officeOption }}">{{ $officeOption }}</option>
                                    @endforeach
                                </select>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <p class="pt-error" data-error-for="fieldOffice" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldExpires">Agreement expiry date <span class="pt-req">*</span></label>
                            <input type="date" id="fieldExpires" class="pt-input">
                            <p class="pt-error" data-error-for="fieldExpires" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldContactName">Contact person <span class="pt-req">*</span></label>
                            <input type="text" id="fieldContactName" class="pt-input" autocomplete="off" placeholder="e.g. Dr. Helen C. Rivera">
                            <p class="pt-error" data-error-for="fieldContactName" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldContactEmail">Contact email <span class="pt-req">*</span></label>
                            <input type="email" id="fieldContactEmail" class="pt-input" autocomplete="off" placeholder="name@organization.org">
                            <p class="pt-error" data-error-for="fieldContactEmail" hidden></p>
                        </div>

                        <div class="pt-field pt-field--full">
                            <span class="pt-label" id="fieldDocsLabel">MOA/MOU and related documents</span>
                            <label class="pt-upload" for="fieldDocs">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                                <strong>Choose files to attach</strong>
                                <span>PDF, DOC, DOCX, PNG, or JPG. Maximum 10 MB per file.</span>
                                <input type="file" id="fieldDocs" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg" multiple aria-labelledby="fieldDocsLabel">
                            </label>
                            <ul id="partnerFormDocs" class="pt-doc-list"></ul>
                        </div>
                    </div>

                    <div class="pt-foot">
                        <div class="pt-foot-right">
                            <button type="button" class="pt-btn pt-btn--ghost" data-form-close>Cancel</button>
                            <button type="submit" class="pt-btn pt-btn--primary" id="partnerFormSubmit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                <span id="partnerFormSubmitLabel">Add partner</span>
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <!-- Feedback toast -->
    <div id="partnerToast" class="pt-toast" role="status" aria-live="polite">
        <span class="pt-toast-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <p id="partnerToastText" style="margin:0"></p>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const $ = (id) => document.getElementById(id);

            const dataElement = $('partnerData');
            let partners = dataElement ? JSON.parse(dataElement.textContent) : [];
            const csrfToken = @json(csrf_token());
            const storeUrl = @json(route('unit-director.partners.store'));
            const updateUrlTemplate = @json(route('unit-director.partners.update', ['partner' => '__ID__']));
            const destroyUrlTemplate = @json(route('unit-director.partners.destroy', ['partner' => '__ID__']));

            const state = { status: 'all', query: '', type: '', sortKey: null, sortDir: null };
            const EXPIRING_DAYS = 90;

            const body = $('partnerBody');
            const countLabel = $('partnerCount');
            const searchInput = $('partnerSearch');
            const typeFilter = $('partnerTypeFilter');
            const clearButton = $('partnerClearFilters');

            const viewModal = $('partnerViewModal');
            const viewPanel = viewModal.querySelector('[role="dialog"]');
            const formModal = $('partnerFormModal');
            const formPanel = formModal.querySelector('[role="dialog"]');
            const form = $('partnerForm');

            let viewedId = null;
            let editingId = null;
            let formDocs = [];
            let viewOpener = null;
            let formOpener = null;
            let toastTimer = null;

            /* ---------- Helpers ---------- */
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[character]));

            const parseISO = (value) => {
                const [year, month, day] = String(value).split('-').map(Number);
                return new Date(year, month - 1, day);
            };

            const daysLeft = (iso) => {
                const today = new Date();
                const start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                return Math.round((parseISO(iso) - start) / 86400000);
            };

            const formatDate = (iso) => parseISO(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

            const statusOf = (partner) => {
                const days = daysLeft(partner.expires);
                if (days < 0) return 'expired';
                if (days <= EXPIRING_DAYS) return 'expiring';
                return 'active';
            };

            const plural = (count, word) => `${count} ${word}${count === 1 ? '' : 's'}`;

            const badgeLabel = (partner) => {
                const days = daysLeft(partner.expires);
                const status = statusOf(partner);
                if (status === 'expired') return 'Expired';
                if (status === 'expiring') return days === 0 ? 'Expires today' : `Expires in ${days}d`;
                return 'Active';
            };

            const badge = (partner) => {
                const status = statusOf(partner);
                return `<span class="pt-badge pt-badge--${status}"><span class="pt-dot" aria-hidden="true"></span>${escapeHtml(badgeLabel(partner))}</span>`;
            };

            const lockScroll = () => {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                document.body.classList.add('scroll-locked');
            };

            const unlockScroll = () => document.body.classList.remove('scroll-locked');

            const trapTab = (event, container, panel) => {
                if (event.key !== 'Tab') return;

                const focusable = [...container.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )].filter((element) => element.getClientRects().length > 0 && !element.closest('[hidden]'));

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
            };

            const showToast = (message) => {
                const toast = $('partnerToast');
                $('partnerToastText').textContent = message;
                toast.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3600);
            };

            const fileIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5Z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>';
            const removeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';

            /* ---------- Filtering, sorting, rendering ---------- */
            const filteredPartners = () => {
                const query = state.query.trim().toLowerCase();

                const list = partners.filter((partner) => {
                    const haystack = [partner.name, partner.type, partner.contact_name, partner.contact_email, ...partner.documents]
                        .join(' ').toLowerCase();

                    return (state.status === 'all' || statusOf(partner) === state.status)
                        && (!state.type || partner.type === state.type)
                        && (!query || haystack.includes(query));
                });

                if (state.sortKey) {
                    const direction = state.sortDir === 'desc' ? -1 : 1;

                    list.sort((a, b) => {
                        if (state.sortKey === 'expires') {
                            return (parseISO(a.expires) - parseISO(b.expires)) * direction;
                        }

                        return a.name.localeCompare(b.name) * direction;
                    });
                }

                return list;
            };

            const updateTabs = () => {
                const counts = { all: partners.length, active: 0, expiring: 0, expired: 0 };
                partners.forEach((partner) => { counts[statusOf(partner)] += 1; });

                document.querySelectorAll('[data-count]').forEach((element) => {
                    element.textContent = counts[element.dataset.count];
                });

                document.querySelectorAll('[data-status-tab]').forEach((tab) => {
                    tab.setAttribute('aria-pressed', String(tab.dataset.statusTab === state.status));
                });
            };

            const updateSortHeaders = () => {
                document.querySelectorAll('[data-sort-th]').forEach((th) => {
                    const active = th.dataset.sortTh === state.sortKey;
                    th.setAttribute('aria-sort', active ? (state.sortDir === 'desc' ? 'descending' : 'ascending') : 'none');
                });
            };

            const emptyRow = (hasPartners) => `
                <tr>
                    <td colspan="6" class="pt-empty">
                        <span class="pt-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                ${hasPartners
                                    ? '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M8 11h6"/>'
                                    : '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>'}
                            </svg>
                        </span>
                        <p class="pt-empty-title">${hasPartners ? 'No partners match your filters.' : 'No partners yet.'}</p>
                        <p class="pt-empty-text">${hasPartners ? 'Try a different search, status, or type.' : 'Add your first partner organization to get started.'}</p>
                        <button type="button" class="pt-btn ${hasPartners ? 'pt-btn--ghost' : 'pt-btn--primary'}" data-empty-action="${hasPartners ? 'clear' : 'add'}">
                            ${hasPartners ? 'Clear filters' : 'Add partner'}
                        </button>
                    </td>
                </tr>`;

            const render = () => {
                const list = filteredPartners();
                const filtersActive = state.status !== 'all' || state.type || state.query.trim();

                updateTabs();
                updateSortHeaders();
                clearButton.classList.toggle('is-visible', Boolean(filtersActive));

                countLabel.textContent = partners.length === 0
                    ? '0 partners.'
                    : `Showing ${list.length} of ${plural(partners.length, 'partner')}.`;

                if (list.length === 0) {
                    body.innerHTML = emptyRow(partners.length > 0);
                    return;
                }

                body.innerHTML = list.map((partner) => {
                    const firstDoc = partner.documents[0];
                    const extra = partner.documents.length - 1;

                    return `
                        <tr>
                            <td>
                                <button type="button" class="pt-org" data-view="${partner.id}" title="View ${escapeHtml(partner.name)}">
                                    ${escapeHtml(partner.name)}
                                </button>
                            </td>
                            <td class="pt-type">${escapeHtml(partner.type)}</td>
                            <td>
                                <span class="pt-contact-name">${escapeHtml(partner.contact_name)}</span>
                                <span class="pt-contact-mail">${escapeHtml(partner.contact_email)}</span>
                            </td>
                            <td>
                                ${firstDoc
                                    ? `<span class="pt-doc" title="${escapeHtml(partner.documents.join(', '))}">${fileIcon}<span>${escapeHtml(firstDoc)}</span>${extra > 0 ? `<span class="pt-more">+${extra} more</span>` : ''}</span>`
                                    : '<span class="pt-doc-empty">No documents</span>'}
                            </td>
                            <td title="${escapeHtml(formatDate(partner.expires))}">${badge(partner)}</td>
                            <td class="pt-action-cell">
                                <span class="pt-action-buttons">
                                    <button type="button" class="pt-btn pt-btn--view" data-view="${partner.id}" aria-label="View ${escapeHtml(partner.name)}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        View
                                    </button>
                                    ${partner.editable !== false ? `
                                    <button type="button" class="pt-btn pt-btn--edit" data-edit="${partner.id}" aria-label="Edit ${escapeHtml(partner.name)}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                        Edit
                                    </button>` : ''}
                                </span>
                            </td>
                        </tr>`;
                }).join('');
            };

            /* ---------- Filter / sort events ---------- */
            document.querySelectorAll('[data-status-tab]').forEach((tab) => {
                tab.addEventListener('click', () => {
                    state.status = tab.dataset.statusTab;
                    render();
                });
            });

            searchInput.addEventListener('input', () => {
                state.query = searchInput.value;
                render();
            });

            typeFilter.addEventListener('change', () => {
                state.type = typeFilter.value;
                render();
            });

            const resetFilters = () => {
                state.status = 'all';
                state.query = '';
                state.type = '';
                searchInput.value = '';
                typeFilter.value = '';
                render();
                searchInput.focus();
            };

            clearButton.addEventListener('click', resetFilters);

            document.querySelectorAll('[data-sort]').forEach((button) => {
                button.addEventListener('click', () => {
                    const key = button.dataset.sort;

                    if (state.sortKey !== key) {
                        state.sortKey = key;
                        state.sortDir = 'asc';
                    } else if (state.sortDir === 'asc') {
                        state.sortDir = 'desc';
                    } else {
                        state.sortKey = null;
                        state.sortDir = null;
                    }

                    render();
                });
            });

            body.addEventListener('click', (event) => {
                const editTrigger = event.target.closest('[data-edit]');

                if (editTrigger) {
                    const partner = partners.find((item) => item.id === Number(editTrigger.dataset.edit));
                    if (partner) openForm(partner, editTrigger);
                    return;
                }

                const viewTrigger = event.target.closest('[data-view]');

                if (viewTrigger) {
                    openView(Number(viewTrigger.dataset.view), viewTrigger);
                    return;
                }

                const emptyAction = event.target.closest('[data-empty-action]');

                if (emptyAction) {
                    if (emptyAction.dataset.emptyAction === 'clear') resetFilters();
                    else openForm(null, emptyAction);
                }
            });

            /* ---------- View modal ---------- */
            const resetRemoveConfirm = () => {
                $('partnerViewConfirm').hidden = true;
                $('partnerViewFoot').hidden = false;
            };

            const noticeFor = (partner) => {
                const days = daysLeft(partner.expires);
                const status = statusOf(partner);
                const date = formatDate(partner.expires);
                const icon = status === 'active'
                    ? '<path d="M20 6 9 17l-5-5"/>'
                    : '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>';

                let text;
                if (status === 'expired') text = `This agreement expired on ${date} (${plural(Math.abs(days), 'day')} ago). Upload a renewed MOA/MOU to keep this partnership current.`;
                else if (status === 'expiring') text = days === 0 ? `This agreement expires today (${date}).` : `This agreement expires on ${date}, in ${plural(days, 'day')}. Start the renewal soon.`;
                else text = `This agreement is active until ${date}.`;

                return `<div class="pt-notice pt-notice--${status}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icon}</svg><span>${escapeHtml(text)}</span></div>`;
            };

            const closeView = ({ restoreFocus = true } = {}) => {
                if (viewModal.classList.contains('hidden')) return;

                viewModal.classList.add('hidden');
                viewModal.setAttribute('aria-hidden', 'true');
                unlockScroll();
                resetRemoveConfirm();

                if (restoreFocus && viewOpener && document.contains(viewOpener)) {
                    viewOpener.focus({ preventScroll: true });
                }
            };

            function openView(id, opener) {
                const partner = partners.find((item) => item.id === id);
                if (!partner) return;

                viewedId = id;
                viewOpener = opener || document.activeElement;
                resetRemoveConfirm();
                const editable = partner.editable !== false;
                $('partnerRemoveButton').style.display = editable ? '' : 'none';
                $('partnerEditButton').style.display = editable ? '' : 'none';

                $('partnerViewTitle').textContent = partner.name;
                $('partnerViewType').textContent = partner.type;
                $('partnerViewBadge').innerHTML = badge(partner);
                $('partnerViewNotice').innerHTML = noticeFor(partner);
                $('partnerViewContact').textContent = partner.contact_name;
                $('partnerViewEmail').textContent = partner.contact_email;
                $('partnerViewEmail').href = `mailto:${partner.contact_email}`;

                const docs = partner.document_items ?? partner.documents.map((name) => ({ name, url: null }));
                $('partnerViewDocs').innerHTML = docs.length
                    ? docs.map((doc) => `
                        <li class="pt-doc-row">
                            ${fileIcon}
                            <span class="pt-doc-name" title="${escapeHtml(doc.name)}">${escapeHtml(doc.name)}</span>
                            <button type="button" class="pt-doc-btn" data-doc-open="${escapeHtml(doc.url || '')}">Open</button>
                        </li>`).join('')
                    : '<li><p class="pt-doc-empty">No documents attached yet. Edit this partner to add one.</p></li>';

                lockScroll();
                viewModal.classList.remove('hidden');
                viewModal.setAttribute('aria-hidden', 'false');
                viewPanel.focus({ preventScroll: true });
            }

            $('partnerViewDocs').addEventListener('click', (event) => {
                const button = event.target.closest('[data-doc-open]');
                if (!button) return;
                if (button.dataset.docOpen) window.open(button.dataset.docOpen, '_blank', 'noopener');
                else showToast('Document link is not available.');
            });

            viewModal.querySelectorAll('[data-view-close]').forEach((button) => button.addEventListener('click', () => closeView()));
            viewModal.addEventListener('click', (event) => { if (!viewPanel.contains(event.target)) closeView(); });
            viewModal.addEventListener('keydown', (event) => trapTab(event, viewModal, viewPanel));

            $('partnerRemoveButton').addEventListener('click', () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                $('partnerViewConfirmText').textContent = `Remove ${partner.name} from the directory? This cannot be undone.`;
                $('partnerViewConfirm').hidden = false;
                $('partnerViewFoot').hidden = true;
                $('partnerCancelRemove').focus();
            });

            $('partnerCancelRemove').addEventListener('click', () => {
                resetRemoveConfirm();
                $('partnerRemoveButton').focus();
            });

            $('partnerConfirmRemove').addEventListener('click', async () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                try {
                    const response = await fetch(destroyUrlTemplate.replace('__ID__', partner.id), {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        showToast(data.message || 'Unable to remove partner.');
                        return;
                    }

                    partners = partners.filter((item) => item.id !== viewedId);
                    viewOpener = searchInput;
                    closeView();
                    render();
                    showToast(data.message || `${partner.name} was removed.`);
                } catch (error) {
                    showToast('Unable to remove partner.');
                }
            });

            $('partnerEditButton').addEventListener('click', () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                const opener = viewOpener;
                closeView({ restoreFocus: false });
                openForm(partner, opener);
            });

            /* ---------- Add / edit form ---------- */
            const fields = {
                name: $('fieldName'),
                type: $('fieldType'),
                office: $('fieldOffice'),
                expires: $('fieldExpires'),
                contactName: $('fieldContactName'),
                contactEmail: $('fieldContactEmail'),
            };

            const setError = (field, message) => {
                const error = form.querySelector(`[data-error-for="${field.id}"]`);
                if (!error) return;

                error.textContent = message || '';
                error.hidden = !message;
                if (message) field.setAttribute('aria-invalid', 'true');
                else field.removeAttribute('aria-invalid');
            };

            const clearErrors = () => Object.values(fields).filter(Boolean).forEach((field) => setError(field, ''));

            const renderFormDocs = () => {
                $('partnerFormDocs').innerHTML = formDocs.map((doc, index) => `
                    <li class="pt-doc-row">
                        ${fileIcon}
                        <span class="pt-doc-name" title="${escapeHtml(doc.name)}">${escapeHtml(doc.name)}</span>
                        <button type="button" class="pt-doc-remove" data-doc-remove="${index}" aria-label="Remove ${escapeHtml(doc.name)}">${removeIcon}</button>
                    </li>`).join('');
            };

            const validate = () => {
                clearErrors();
                const errors = [];
                const add = (field, message) => { setError(field, message); errors.push(field); };

                if (!fields.name.value.trim()) add(fields.name, 'Enter the organization name.');
                if (!fields.type.value) add(fields.type, 'Select a partner type.');
                if (fields.office && !fields.office.value) add(fields.office, 'Select the lead implementing office.');
                if (!fields.contactName.value.trim()) add(fields.contactName, 'Enter a contact person.');

                const email = fields.contactEmail.value.trim();
                if (!email) add(fields.contactEmail, 'Enter a contact email.');
                else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) add(fields.contactEmail, 'Enter a valid email, like name@organization.org.');

                if (!fields.expires.value) add(fields.expires, 'Choose the agreement expiry date.');

                return errors;
            };

            const closeForm = ({ restoreFocus = true } = {}) => {
                if (formModal.classList.contains('hidden')) return;

                formModal.classList.add('hidden');
                formModal.setAttribute('aria-hidden', 'true');
                unlockScroll();

                if (restoreFocus && formOpener && document.contains(formOpener)) {
                    formOpener.focus({ preventScroll: true });
                }
            };

            function openForm(partner, opener) {
                editingId = partner ? partner.id : null;
                formOpener = opener || document.activeElement;

                form.reset();
                clearErrors();

                $('partnerFormTitle').textContent = partner ? 'Edit partner' : 'Add partner';
                $('partnerFormSubmitLabel').textContent = partner ? 'Save changes' : 'Add partner';

                fields.name.value = partner?.name ?? '';
                fields.type.value = partner?.type ?? '';
                if (fields.office) fields.office.value = partner?.office ?? '';
                fields.expires.value = partner?.expires ?? '';
                fields.contactName.value = partner?.contact_name ?? '';
                fields.contactEmail.value = partner?.contact_email ?? '';
                formDocs = partner
                    ? (partner.document_items ? partner.document_items.map((doc) => ({ id: doc.id, name: doc.name, url: doc.url })) : partner.documents.map((name) => ({ name })))
                    : [];
                renderFormDocs();

                lockScroll();
                formModal.classList.remove('hidden');
                formModal.setAttribute('aria-hidden', 'false');
                fields.name.focus({ preventScroll: true });
            }

            $('addPartnerButton').addEventListener('click', (event) => openForm(null, event.currentTarget));

            $('fieldDocs').addEventListener('change', (event) => {
                [...event.target.files].forEach((file) => {
                    if (!formDocs.some((doc) => doc.name === file.name)) formDocs.push({ name: file.name, file });
                });
                event.target.value = '';
                renderFormDocs();
            });

            $('partnerFormDocs').addEventListener('click', (event) => {
                const remove = event.target.closest('[data-doc-remove]');
                if (!remove) return;

                formDocs.splice(Number(remove.dataset.docRemove), 1);
                renderFormDocs();
            });

            Object.values(fields).forEach((field) => {
                field.addEventListener('input', () => setError(field, ''));
                field.addEventListener('change', () => setError(field, ''));
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                const errors = validate();

                if (errors.length > 0) {
                    errors[0].focus();
                    return;
                }

                const wasEditing = editingId !== null;
                const formData = new FormData();
                formData.append('name', fields.name.value.trim());
                formData.append('type', fields.type.value);
                if (fields.office) formData.append('office', fields.office.value);
                formData.append('expires', fields.expires.value);
                formData.append('contact_name', fields.contactName.value.trim());
                formData.append('contact_email', fields.contactEmail.value.trim());

                if (wasEditing) {
                    formData.append('_method', 'PUT');
                    formDocs.filter((doc) => doc.id).forEach((doc) => formData.append('kept_agreements[]', doc.id));
                }
                formDocs.filter((doc) => doc.file).forEach((doc) => formData.append('files[]', doc.file, doc.name));

                try {
                    const url = wasEditing ? updateUrlTemplate.replace('__ID__', editingId) : storeUrl;
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                        body: formData,
                    });
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        const firstError = Object.values(data.errors ?? {})[0]?.[0] || data.message || 'Unable to save partner.';
                        showToast(firstError);
                        return;
                    }

                    closeForm();
                    showToast(data.message || 'Partner saved.');
                    window.setTimeout(() => window.location.reload(), 400);
                } catch (error) {
                    showToast('Unable to save partner.');
                }
            });

            formModal.querySelectorAll('[data-form-close]').forEach((button) => button.addEventListener('click', () => closeForm()));
            formModal.addEventListener('click', (event) => { if (!formPanel.contains(event.target)) closeForm(); });
            formModal.addEventListener('keydown', (event) => trapTab(event, formModal, formPanel));

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;

                if (!formModal.classList.contains('hidden')) closeForm();
                else if (!viewModal.classList.contains('hidden')) closeView();
            });

            render();
        });
    </script>
@endpush