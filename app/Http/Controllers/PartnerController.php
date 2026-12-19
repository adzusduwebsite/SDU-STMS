<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\PartnerAgreement;
use App\Models\PartnerContribution;
use App\Models\PartnerInstitution;
use App\Services\AuditService;
use App\Services\FileStorageService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function directorIndex(): View
    {
        $partnerTypes = PartnerInstitution::TYPES;
        $offices = Office::orderBy('code')->pluck('code')->all();
        $partners = $this->partnerRows();

        return view('unit-director.partners', compact('partnerTypes', 'partners', 'offices'));
    }

    public function officeHeadIndex(Request $request): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $partnerTypes = PartnerInstitution::TYPES;
        $partners = $this->partnerRows();

        return view('office-head.partners', compact('partnerTypes', 'partners', 'officeCode'));
    }

    public function store(Request $request, FileStorageService $files, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $data = $this->validatePartner($request, $user);

        $partner = DB::transaction(function () use ($request, $user, $data, $files) {
            $officeId = $user->isOfficeHead()
                ? $user->office_id
                : Office::where('code', strtoupper($data['office']))->value('id');

            $partner = PartnerInstitution::create([
                'lead_office_id' => $officeId,
                'created_by' => $user->id,
                'name' => trim($data['name']),
                'type' => $data['type'],
                'contact_person' => trim($data['contact_name']),
                'email' => trim($data['contact_email']),
                'phone' => $data['phone'] ?? null,
                'expiry_date' => $data['expires'],
                'signed_by' => $data['signed_by'] ?? null,
            ]);

            $this->storeAgreements($request, $partner, $files);

            return $partner;
        });

        AuditService::record($user, 'partner-change', 'Added partner '.$partner->name.'.');

        $this->notifyIfExpiring($partner, $notifications);

        $row = $this->partnerRows($partner->id)[0] ?? null;
        $message = $partner->name.' was added to the directory.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'partner' => $row]);
        }

        return back()->with('status', $message);
    }

    public function update(Request $request, PartnerInstitution $partner, FileStorageService $files, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $this->authorizePartner($user, $partner);
        $data = $this->validatePartner($request, $user, $partner);

        DB::transaction(function () use ($request, $user, $data, $partner, $files) {
            $payload = [
                'name' => trim($data['name']),
                'type' => $data['type'],
                'contact_person' => trim($data['contact_name']),
                'email' => trim($data['contact_email']),
                'phone' => $data['phone'] ?? null,
                'expiry_date' => $data['expires'],
                'signed_by' => $data['signed_by'] ?? null,
            ];

            if ($user->isDirector() && ! empty($data['office'])) {
                $payload['lead_office_id'] = Office::where('code', strtoupper($data['office']))->value('id');
            }

            $partner->update($payload);

            if ($request->has('kept_agreements')) {
                $keepIds = array_map('intval', (array) $request->input('kept_agreements', []));
                $removed = $partner->agreements()->whereNotIn('id', $keepIds)->get();
                foreach ($removed as $agreement) {
                    $files->delete($agreement->file_reference);
                    $agreement->delete();
                }
            }

            $this->storeAgreements($request, $partner, $files);
        });

        AuditService::record($user, 'partner-change', 'Updated partner '.$partner->name.'.');
        $this->notifyIfExpiring($partner, $notifications);

        $row = $this->partnerRows($partner->id)[0] ?? null;
        $message = 'Changes to '.$partner->name.' were saved.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'partner' => $row]);
        }

        return back()->with('status', $message);
    }

    public function destroy(Request $request, PartnerInstitution $partner, FileStorageService $files): JsonResponse|RedirectResponse
    {
        $this->authorizePartner($request->user(), $partner);
        $name = $partner->name;

        foreach ($partner->agreements as $agreement) {
            $files->delete($agreement->file_reference);
        }

        $partner->delete();

        AuditService::record($request->user(), 'partner-change', 'Removed partner '.$name.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => $name.' was removed.']);
        }

        return back()->with('status', $name.' was removed.');
    }

    public function storeContribution(Request $request, PartnerInstitution $partner): JsonResponse|RedirectResponse
    {
        $this->authorizePartner($request->user(), $partner);

        $data = $request->validate([
            'period_type' => ['required', Rule::in(PartnerContribution::PERIOD_TYPES)],
            'period_label' => ['required', 'string', 'max:80'],
            'training_count' => ['required', 'integer', 'min:0'],
            'staff_reached' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $contribution = $partner->contributions()->create($data);

        AuditService::record($request->user(), 'partner-change', 'Logged contribution for '.$partner->name.' ('.$contribution->period_label.').');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Contribution recorded.', 'contribution' => $contribution]);
        }

        return back()->with('status', 'Contribution recorded.');
    }

    public function destroyContribution(Request $request, PartnerContribution $contribution): JsonResponse|RedirectResponse
    {
        $partner = $contribution->partner;
        $this->authorizePartner($request->user(), $partner);
        $contribution->delete();

        AuditService::record($request->user(), 'partner-change', 'Removed contribution from '.$partner->name.'.');

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Contribution removed.']);
        }

        return back()->with('status', 'Contribution removed.');
    }

    private function validatePartner(Request $request, $user, ?PartnerInstitution $existing = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:200'],
            'type' => ['required', Rule::in(PartnerInstitution::TYPES)],
            'contact_name' => ['required', 'string', 'max:150'],
            'contact_email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'expires' => ['required', 'date'],
            'signed_by' => ['nullable', 'string', 'max:150'],
        ];

        if ($user->isDirector()) {
            $rules['office'] = ['required', 'string', 'exists:offices,code'];
        }

        $data = $request->validate($rules);

        $files = array_merge(
            $request->file('files', []) ?? [],
            $request->file('documents', []) ?? []
        );

        foreach ($files as $file) {
            if (! $file) {
                continue;
            }
            $extension = strtolower($file->getClientOriginalExtension());
            if (! in_array($extension, FileStorageService::ALLOWED_EXTENSIONS, true)) {
                throw ValidationException::withMessages(['files' => 'Allowed file types: PDF, DOC, DOCX, PNG, JPG.']);
            }
            if ($file->getSize() > FileStorageService::MAX_BYTES) {
                throw ValidationException::withMessages(['files' => 'Each file must be 10 MB or smaller.']);
            }
        }

        return $data;
    }

    private function storeAgreements(Request $request, PartnerInstitution $partner, FileStorageService $files): void
    {
        $uploads = array_merge(
            $request->file('files', []) ?? [],
            $request->file('documents', []) ?? []
        );

        foreach ($uploads as $file) {
            if (! $file) {
                continue;
            }

            $stored = $files->store($file, 'uploads/partner-agreements');

            PartnerAgreement::create([
                'partner_id' => $partner->id,
                'file_name' => $stored['file_name'],
                'file_reference' => $stored['file_reference'],
                'uploaded_at' => now(),
            ]);
        }
    }

    private function authorizePartner($user, PartnerInstitution $partner): void
    {
        if ($user->isDirector()) {
            return;
        }

        abort_unless($user->isOfficeHead() && $partner->lead_office_id === $user->office_id, 403, 'You can only edit partner records for your own office.');
    }

    private function notifyIfExpiring(PartnerInstitution $partner, NotificationService $notifications): void
    {
        if (! $partner->expiry_date) {
            return;
        }

        $days = now()->startOfDay()->diffInDays($partner->expiry_date->copy()->startOfDay(), false);

        if ($days <= 90) {
            $notifications->notifyPartnerExpiring($partner, (int) $days);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function partnerRows(?int $onlyId = null): array
    {
        $user = auth()->user();

        return PartnerInstitution::with(['leadOffice', 'agreements', 'contributions'])
            ->when($onlyId, fn ($q) => $q->where('id', $onlyId))
            ->orderBy('name')
            ->get()
            ->map(function (PartnerInstitution $partner) use ($user) {
                $editable = $user?->isDirector()
                    || ($user?->isOfficeHead() && $partner->lead_office_id === $user->office_id);

                return [
                    'id' => $partner->id,
                    'name' => $partner->name,
                    'type' => $partner->type,
                    'contact_name' => $partner->contact_person,
                    'contact_email' => $partner->email,
                    'phone' => $partner->phone,
                    'signed_by' => $partner->signed_by,
                    'documents' => $partner->agreements->pluck('file_name')->all(),
                    'document_items' => $partner->agreements->map(fn (PartnerAgreement $agreement) => [
                        'id' => $agreement->id,
                        'name' => $agreement->file_name,
                        'url' => $agreement->url(),
                    ])->all(),
                    'expires' => $partner->expiry_date?->toDateString(),
                    'office' => $partner->leadOffice?->code,
                    'office_id' => $partner->lead_office_id,
                    'editable' => $editable,
                    'contributions' => $partner->contributions->map(fn (PartnerContribution $c) => [
                        'id' => $c->id,
                        'period_type' => $c->period_type,
                        'period_label' => $c->period_label,
                        'training_count' => $c->training_count,
                        'staff_reached' => $c->staff_reached,
                        'description' => $c->description,
                    ])->all(),
                ];
            })->all();
    }
}
