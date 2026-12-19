<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Office;
use App\Models\TrainingRecord;
use App\Models\User;
use App\Services\CompetencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DirectoryController extends Controller
{
    public function director(CompetencyService $competencyService): View
    {
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];
        $officeColors = DashboardController::OFFICE_COLORS;

        $officeModels = Office::orderByRaw("CASE WHEN code = 'SDU' THEN 1 ELSE 0 END")
            ->orderBy('code')
            ->get();

        $offices = [];

        foreach ($officeModels as $office) {
            $users = User::with('office')
                ->where('office_id', $office->id)
                ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
                ->where('status', User::STATUS_ACTIVE)
                ->orderBy('name')
                ->get();

            $profiles = $competencyService->staffProfiles($users);
            $head = $users->firstWhere('role', User::ROLE_OFFICE_HEAD);

            $staff = $profiles->map(function ($profile) use ($office) {
                $events = collect($profile['events'])->map(function ($event) use ($office) {
                    $iso = $event['iso_date'] ?? null;
                    $dateLabel = $iso ? Carbon::parse($iso)->format('M j, Y') : ($event['date'] ?? '');

                    return [
                        'title' => $event['title'],
                        'date' => $iso,
                        'dateLabel' => $dateLabel,
                        'role' => $event['role'],
                        'category' => $event['category'],
                        'nature' => $event['nature'],
                        'scope' => $event['scope'],
                        'venue' => $event['venue'],
                        'certificates' => $event['certificates'] ?? [],
                        'certificate_links' => $event['certificate_links'] ?? [],
                        'office' => $office->code,
                    ];
                })->values()->all();

                return [
                    'name' => $profile['name'],
                    'role' => $profile['role'],
                    'events' => $events,
                    'total' => count($events),
                    'facilitated' => $profile['facilitated'],
                    'participated' => $profile['participated'],
                    'organized' => $profile['organized'],
                    'speaker' => $profile['speaker'],
                ];
            })->values()->all();

            $trainings = collect($staff)->flatMap(fn ($member) => array_map(
                fn ($event) => $event + ['staff' => $member['name']],
                $member['events']
            ))->values()->all();

            $offices[] = [
                'code' => $office->code,
                'logo' => 'images/offices/'.$office->code.' Logo.png',
                'color' => self::officeColor($office->code, $officeColors),
                'head' => $head?->name ?? ($staff[0]['name'] ?? '—'),
                'staff' => $staff,
                'trainings' => $trainings,
            ];
        }

        $trainingPool = Category::ofType(Category::TYPE_TRAINING)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Category $category) => [
                'title' => $category->name,
                'category' => $category->name,
                'nature' => 'Internal',
                'scope' => 'Local',
                'venue' => 'SDU Campus',
            ])->all();
        $trainingRoles = TrainingRecord::ROLES;

        return view('unit-director.directories', compact('academicYears', 'offices', 'trainingPool', 'trainingRoles'));
    }

    public function officeHead(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $displayName = $user->name;
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $users = User::with('office')
            ->where('office_id', $user->office_id)
            ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $profiles = $competencyService->staffProfiles($users);

        $staffDirectory = [];
        $directoryData = [];

        foreach ($profiles as $index => $profile) {
            $staffDirectory[] = [
                'name' => $profile['name'],
                'role' => $profile['role'],
                'total' => $profile['total'],
                'facilitated' => $profile['facilitated'],
                'participated' => $profile['participated'],
                'organized' => $profile['organized'],
                'speaker' => $profile['speaker'],
            ];

            $events = collect($profile['events'])->map(function ($event) {
                $iso = $event['iso_date'] ?? null;
                $formatted = $iso ? Carbon::parse($iso)->format('M j, Y') : ($event['date'] ?? '—');

                return [
                    'title' => $event['title'],
                    'role' => $event['role'],
                    'date' => $formatted,
                    'dateLabel' => $formatted,
                    'month' => $iso ? (int) Carbon::parse($iso)->format('n') : 0,
                    'venue' => $event['venue'] ?: '—',
                    'category' => $event['category'] ?: '—',
                    'nature' => $event['nature'] ?: '—',
                    'scope' => $event['scope'] ?: '—',
                    'certificates' => $event['certificates'] ?? [],
                ];
            })->sortByDesc(fn ($event) => $event['date'])->values()->all();

            $directoryData[] = [
                'name' => $profile['name'],
                'role' => $profile['role'],
                'office' => $officeCode,
                'events' => $events,
            ];
        }

        return view('office-head.directories', compact(
            'officeCode',
            'displayName',
            'academicYears',
            'staffDirectory',
            'directoryData',
        ));
    }

    private static function officeColor(string $code, array $map): string
    {
        if (isset($map[$code])) {
            return $map[$code];
        }

        return '#4318FF';
    }
}
