<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Office;
use Illuminate\Database\Seeder;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        $offices = [
            'SDU' => 'Social Development Unit',
            'ACCA' => 'Ateneo Center for Community Action',
            'ACES' => 'Ateneo Center for Economic Studies',
            'ACLG' => 'Ateneo Center for Local Governance',
            'APC' => 'Ateneo Peace Center',
            'CCES' => 'Center for Community Engagement and Service',
            'ALTEC' => 'Alternative Technologies Center',
        ];

        foreach ($offices as $code => $name) {
            Office::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        $catalog = [
            Category::TYPE_TRAINING => [
                'Community Organizing',
                'Peace Education & Advocacy',
                'Cultural Heritage & Arts',
                'Leadership & Governance',
                'Project Management',
                'Environmental Stewardship',
                'Health and Safety',
                'Digital Competency',
                'Other',
            ],
            Category::TYPE_COMPETENCY => [
                'Community Facilitation',
                'Community Organizing',
                'Data Literacy',
                'Digital Records Handling',
                'Facilitation',
                'Grant Writing',
                'Leadership',
                'Monitoring & Evaluation',
                'Peace Education',
                'Program Evaluation',
                'Project Management',
                'Project Planning',
                'Public Speaking',
                'Stakeholder Engagement',
                'Volunteer Coordination',
                'Written Communication',
            ],
            Category::TYPE_KNOWLEDGE => [
                'Community Development',
                'Community Needs Assessment',
                'Conflict Resolution',
                'Cultural Heritage Documentation',
                'Data Privacy',
                'Environmental Policy Basics',
                'Human Rights Advocacy',
                'Participatory Learning',
                'Policy Analysis',
                'Policy and Governance',
                'Records Management',
                'Research Methods',
                'Statistical Analysis',
            ],
        ];

        foreach ($catalog as $type => $names) {
            foreach ($names as $name) {
                Category::firstOrCreate(
                    ['type' => $type, 'name' => $name],
                    ['is_active' => true]
                );
            }
        }
    }
}
