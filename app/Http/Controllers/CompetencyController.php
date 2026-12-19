<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Services\CompetencyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompetencyController extends Controller
{
    public function findStaff(Request $request, CompetencyService $competencyService): View
    {
        $catalog = $competencyService->tagCatalog();

        $competencies = $catalog['competencies']->values()->map(fn (Category $category) => [
            'id' => 'sk-'.$category->id,
            'name' => $category->name,
            'category' => 'Competency',
        ])->all();

        $knowledgeAreas = $catalog['knowledge']->values()->map(fn (Category $category) => [
            'id' => 'kn-'.$category->id,
            'name' => $category->name,
            'category' => 'Knowledge',
        ])->all();

        $skillIdsByName = $catalog['competencies']->mapWithKeys(fn (Category $category) => [$category->name => 'sk-'.$category->id])->all();
        $knowledgeIdsByName = $catalog['knowledge']->mapWithKeys(fn (Category $category) => [$category->name => 'kn-'.$category->id])->all();

        $users = User::with('office')
            ->whereIn('role', [User::ROLE_STAFF, User::ROLE_OFFICE_HEAD])
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $profiles = $competencyService->staffProfiles($users);

        $staffMembers = $profiles->map(function ($profile) use ($skillIdsByName, $knowledgeIdsByName) {
            return [
                'id' => $profile['id'],
                'name' => $profile['name'],
                'office' => $profile['office'],
                'skills' => array_values(array_filter(array_map(fn ($name) => $skillIdsByName[$name] ?? null, $profile['skills']))),
                'knowledge' => array_values(array_filter(array_map(fn ($name) => $knowledgeIdsByName[$name] ?? null, $profile['knowledge']))),
                'trainings' => $profile['training_history'],
            ];
        })->all();

        $assignUrl = route('unit-director.training-assignments');

        return view('unit-director.find-staff-competency', compact(
            'competencies',
            'knowledgeAreas',
            'staffMembers',
            'assignUrl',
        ));
    }

    public function staffCompetencies(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $displayName = $user->name;

        $officeUsers = User::with('office')
            ->where('office_id', $user->office_id)
            ->whereIn('role', [User::ROLE_OFFICE_HEAD, User::ROLE_STAFF])
            ->where('status', User::STATUS_ACTIVE)
            ->orderBy('name')
            ->get();

        $profiles = $competencyService->staffProfiles($officeUsers);

        $staffCompetencies = $profiles->map(fn ($profile) => [
            'name' => $profile['name'],
            'role' => $profile['role'],
            'skills' => $profile['skills'],
            'knowledge' => $profile['knowledge'],
            'training_history' => $profile['training_history'],
        ])->values()->all();

        $allCompetencies = collect($staffCompetencies)
            ->pluck('skills')
            ->flatten()
            ->unique()
            ->sort()
            ->values()
            ->all();

        $staffCount = count($staffCompetencies);

        $staffProfiles = collect($staffCompetencies)
            ->map(static fn (array $staff): array => [
                'name' => $staff['name'],
                'role' => $staff['role'],
                'knowledge' => $staff['knowledge'],
                'training_history' => $staff['training_history'],
            ])
            ->all();

        return view('office-head.staff-competencies', compact(
            'officeCode',
            'displayName',
            'staffCompetencies',
            'allCompetencies',
            'staffCount',
            'staffProfiles',
        ));
    }

    public function officeHeadMyCompetencies(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $officeCode = $user->officeCode;
        $competencies = $competencyService->cardsForUser($user)->all();
        $competencyTags = collect($competencies)->where('type', 'competency')->pluck('name')->values()->all();
        $knowledgeTags = collect($competencies)->where('type', 'knowledge')->pluck('name')->values()->all();

        return view('office-head.my-competencies', compact(
            'officeCode',
            'competencies',
            'competencyTags',
            'knowledgeTags',
        ));
    }

    public function staffMyCompetencies(Request $request, CompetencyService $competencyService): View
    {
        $user = $request->user();
        $competencies = $competencyService->cardsForUser($user)->all();
        $competencyTags = collect($competencies)->where('type', 'competency')->pluck('name')->values()->all();
        $knowledgeTags = collect($competencies)->where('type', 'knowledge')->pluck('name')->values()->all();

        return view('staff.my-competencies', compact(
            'competencies',
            'competencyTags',
            'knowledgeTags',
        ));
    }
}
