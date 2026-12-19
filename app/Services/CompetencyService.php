<?php

namespace App\Services;

use App\Models\Category;
use App\Models\TrainingRecord;
use App\Models\User;
use Illuminate\Support\Collection;

class CompetencyService
{
    /**
     * Competency/knowledge tags mapped to a user's training records.
     */
    public function cardsForUser(User $user): Collection
    {
        $records = TrainingRecord::with(['tags', 'roles'])
            ->where('user_id', $user->id)
            ->orderByDesc('start_date')
            ->get();

        $grouped = [];

        foreach ($records as $record) {
            $role = $record->roles->pluck('role')->first() ?? 'Participant';

            foreach ($record->tags as $tag) {
                if (! in_array($tag->type, [Category::TYPE_COMPETENCY, Category::TYPE_KNOWLEDGE], true)) {
                    continue;
                }

                $key = $tag->id;

                if (! isset($grouped[$key])) {
                    $grouped[$key] = [
                        'name' => $tag->name,
                        'group' => $tag->type === Category::TYPE_KNOWLEDGE ? 'Knowledge' : 'Competency',
                        'type' => $tag->type === Category::TYPE_KNOWLEDGE ? 'knowledge' : 'competency',
                        'attended' => 0,
                        'conducted' => 0,
                        'sessions' => 0,
                        'latest' => null,
                        'latest_ts' => 0,
                        'progress' => 100,
                        'trainings' => [],
                    ];
                }

                if ($record->record_type === 'Attended') {
                    $grouped[$key]['attended']++;
                } else {
                    $grouped[$key]['conducted']++;
                }

                $grouped[$key]['sessions']++;
                $ts = $record->start_date?->timestamp ?? 0;

                if ($ts > $grouped[$key]['latest_ts']) {
                    $grouped[$key]['latest_ts'] = $ts;
                    $grouped[$key]['latest'] = $record->start_date?->format('M j, Y');
                }

                $grouped[$key]['trainings'][] = [
                    'title' => $record->title,
                    'date' => $record->start_date?->format('M j, Y'),
                    'role' => $role,
                    'record_type' => $record->record_type,
                ];
            }
        }

        return collect($grouped)
            ->sortBy(fn ($item) => $item['name'])
            ->map(function ($item) {
                unset($item['latest_ts']);

                return $item;
            })
            ->values();
    }

    /**
     * @return array{competencies: Collection<int, Category>, knowledge: Collection<int, Category>}
     */
    public function tagCatalog(): array
    {
        return [
            'competencies' => Category::ofType(Category::TYPE_COMPETENCY)->orderBy('name')->get(),
            'knowledge' => Category::ofType(Category::TYPE_KNOWLEDGE)->orderBy('name')->get(),
        ];
    }

    /**
     * Build staff competency data for directories / find staff.
     *
     * @param  Collection<int, User>  $users
     * @return Collection<int, array<string, mixed>>
     */
    public function staffProfiles(Collection $users): Collection
    {
        $users->loadMissing([
            'office',
            'trainingRecords' => function ($query) {
                $query->with(['category', 'roles', 'tags', 'certificates'])->orderByDesc('start_date');
            },
        ]);

        return $users->map(function (User $user) {
            $records = $user->trainingRecords;

            $skills = $records->flatMap(fn ($record) => $record->tags->where('type', Category::TYPE_COMPETENCY))
                ->pluck('name')->unique()->sort()->values()->all();
            $knowledge = $records->flatMap(fn ($record) => $record->tags->where('type', Category::TYPE_KNOWLEDGE))
                ->pluck('name')->unique()->sort()->values()->all();

            $roleCounts = ['Participant' => 0, 'Facilitator' => 0, 'Organizer' => 0, 'Speaker' => 0, 'Host/Emcee' => 0, 'Documenter' => 0];
            $events = [];

            foreach ($records as $record) {
                $roles = $record->roles->pluck('role')->all() ?: ['Participant'];
                $primaryRole = $roles[0];

                if (isset($roleCounts[$primaryRole])) {
                    $roleCounts[$primaryRole]++;
                }

                $events[] = [
                    'title' => $record->title,
                    'date' => $record->start_date?->format('M j, Y'),
                    'iso_date' => $record->start_date?->toDateString(),
                    'month' => (int) $record->start_date?->format('n'),
                    'role' => $primaryRole,
                    'roles' => $roles,
                    'category' => $record->category?->name,
                    'nature' => $record->nature,
                    'scope' => $record->scope,
                    'venue' => $record->venue,
                    'record_type' => $record->record_type,
                    'office' => $user->office?->code,
                    'certificates' => $record->certificates->map(fn ($c) => $c->file_name)->all(),
                    'certificate_links' => $record->certificates->map(fn ($c) => ['name' => $c->file_name, 'url' => $c->url()])->all(),
                ];
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->isOfficeHead() ? 'Office Head' : 'Staff',
                'office' => $user->office?->code,
                'skills' => $skills,
                'knowledge' => $knowledge,
                'training_history' => $records->take(20)->map(fn ($record) => [
                    'title' => $record->title,
                    'date' => $record->start_date?->format('M j, Y'),
                    'role' => $record->roles->pluck('role')->first() ?? 'Participant',
                    'category' => $record->category?->name,
                ])->all(),
                'events' => $events,
                'total' => count($events),
                'facilitated' => $roleCounts['Facilitator'],
                'participated' => $roleCounts['Participant'],
                'organized' => $roleCounts['Organizer'],
                'speaker' => $roleCounts['Speaker'],
            ];
        });
    }
}
