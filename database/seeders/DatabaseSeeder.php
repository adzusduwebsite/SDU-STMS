<?php

namespace Database\Seeders;

use App\Models\ActionHistory;
use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\AssignmentCompetency;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Notification;
use App\Models\Office;
use App\Models\PartnerAgreement;
use App\Models\PartnerContribution;
use App\Models\PartnerInstitution;
use App\Models\TrainingEvaluation;
use App\Models\TrainingRecord;
use App\Models\TrainingRecordRole;
use App\Models\TrainingRecordTag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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

        $officeModels = [];
        foreach ($offices as $code => $name) {
            $officeModels[$code] = Office::firstOrCreate(['code' => $code], ['name' => $name]);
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

        $categoryIds = [];
        foreach ($catalog as $type => $names) {
            foreach ($names as $name) {
                $category = Category::firstOrCreate(
                    ['type' => $type, 'name' => $name],
                    ['is_active' => true]
                );
                $categoryIds[$type][$name] = $category->id;
            }
        }

        $password = Hash::make('password');
        $demoEmail = fn (string $name) => strtolower(str_replace([' ', '.', "'"], ['', '.', ''], $name)).'@adzu.edu.ph';

        $makeUser = function (array $attributes) use ($officeModels) {
            return User::firstOrCreate(
                ['email' => $attributes['email']],
                [
                    'office_id' => $officeModels[$attributes['office']]->id,
                    'name' => $attributes['name'],
                    'password' => Hash::make('password'),
                    'role' => $attributes['role'],
                    'status' => $attributes['status'] ?? User::STATUS_ACTIVE,
                    'rejection_reason' => $attributes['rejection_reason'] ?? null,
                    'contact_number' => $attributes['contact_number'] ?? '+63 991 000 0000',
                    'employment_status' => $attributes['employment_status'] ?? 'Regular',
                    'job_function' => $attributes['job_function'] ?? 'Staff',
                ]
            );
        };

        $director = $makeUser([
            'name' => 'SDU Director',
            'email' => 'director@adzu.edu.ph',
            'office' => 'SDU',
            'role' => User::ROLE_DIRECTOR,
            'employment_status' => 'Regular',
            'job_function' => 'Unit Director',
        ]);

        $officeHeads = [
            'ACCA' => $makeUser(['name' => 'Carlos Miguel V. Tingson', 'email' => 'officehead@adzu.edu.ph', 'office' => 'ACCA', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
            'ACES' => $makeUser(['name' => 'Mark Anthony S. Joven', 'email' => 'mark.joven@adzu.edu.ph', 'office' => 'ACES', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
            'ACLG' => $makeUser(['name' => 'Jasmine Rose L. Aquino', 'email' => 'jasmine.aquino@adzu.edu.ph', 'office' => 'ACLG', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
            'APC' => $makeUser(['name' => 'Joshua Emmanuel R. Cruz', 'email' => 'joshua.cruz@adzu.edu.ph', 'office' => 'APC', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
            'CCES' => $makeUser(['name' => 'Allan Christopher M. Torres', 'email' => 'allan.torres@adzu.edu.ph', 'office' => 'CCES', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
            'ALTEC' => $makeUser(['name' => 'Michael Angelo G. Perez', 'email' => 'michael.perez@adzu.edu.ph', 'office' => 'ALTEC', 'role' => User::ROLE_OFFICE_HEAD, 'job_function' => 'Office Head']),
        ];

        $staffSeeds = [
            ['Elena Mae R. Castro', 'ACCA', 'staff@adzu.edu.ph'],
            ['Gabriel H. Luna', 'ACCA', null],
            ['Fernando J. Mercado', 'ACCA', null],
            ['Ricardo P. Alindayu', 'ACCA', null],
            ['Bernadette C. Gonzales', 'ACCA', null],
            ['Angela Mae T. Ramirez', 'ACES', null],
            ['Paolo Miguel C. Fernandez', 'ACES', null],
            ['Ramon B. Villanueva', 'ACLG', null],
            ['Cristina P. Dela Rosa', 'ACLG', null],
            ['Kimberly Anne S. Garcia', 'APC', null],
            ['Daniel P. Mendoza', 'APC', null],
            ['Patricia Nicole B. Ramos', 'CCES', null],
            ['Erica Jane D. Castillo', 'CCES', null],
            ['Hannah Grace L. Navarro', 'ALTEC', null],
            ['Jerome D. Villanueva', 'ALTEC', null],
            ['Beatrice G. Solis', 'SDU', null],
            ['Victoriano F. Santos', 'SDU', null],
            ['Luzviminda M. Diaz', 'SDU', null],
        ];

        $staff = [];
        foreach ($staffSeeds as [$name, $office, $email]) {
            $staff[] = $makeUser([
                'name' => $name,
                'email' => $email ?: $demoEmail($name),
                'office' => $office,
                'role' => User::ROLE_STAFF,
                'job_function' => 'Staff',
            ]);
        }

        $elena = collect($staff)->firstWhere('email', 'staff@adzu.edu.ph');

        $makeUser([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan.delacruz@adzu.edu.ph',
            'office' => 'ACCA',
            'role' => User::ROLE_STAFF,
            'status' => User::STATUS_PENDING,
        ]);

        $makeUser([
            'name' => 'Marco D. Salazar',
            'email' => 'marco.salazar@adzu.edu.ph',
            'office' => 'ACLG',
            'role' => User::ROLE_STAFF,
            'status' => User::STATUS_REJECTED,
            'rejection_reason' => 'Duplicate registration',
        ]);

        $seedDemoFile = function (string $name): string {
            $path = 'uploads/demo/'.$name;
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, 'SDU-STMS demo document placeholder for '.$name);
            }

            return $path;
        };

        $addTraining = function (
            User $user,
            string $title,
            string $category,
            string $start,
            string $end,
            string $recordType,
            array $roles,
            array $competencies = [],
            array $knowledge = [],
            string $nature = 'Internal',
            string $scope = 'Local',
            string $venue = 'SDU Conference Hall',
            string $description = ''
        ) use ($categoryIds) {
            $existing = TrainingRecord::withTrashed()
                ->where('user_id', $user->id)
                ->where('title', $title)
                ->whereDate('start_date', $start)
                ->first();

            if ($existing) {
                return $existing;
            }

            $record = TrainingRecord::create([
                'user_id' => $user->id,
                'category_id' => $categoryIds[Category::TYPE_TRAINING][$category],
                'title' => $title,
                'venue' => $venue,
                'start_date' => $start,
                'end_date' => $end,
                'nature' => $nature,
                'scope' => $scope,
                'record_type' => $recordType,
                'description' => $description ?: 'Sample record seeded for SDU-STMS.',
            ]);

            foreach ($roles as $role) {
                TrainingRecordRole::create(['training_record_id' => $record->id, 'role' => $role]);
            }

            foreach ($competencies as $name) {
                if (isset($categoryIds[Category::TYPE_COMPETENCY][$name])) {
                    TrainingRecordTag::create([
                        'training_record_id' => $record->id,
                        'category_id' => $categoryIds[Category::TYPE_COMPETENCY][$name],
                    ]);
                }
            }

            foreach ($knowledge as $name) {
                if (isset($categoryIds[Category::TYPE_KNOWLEDGE][$name])) {
                    TrainingRecordTag::create([
                        'training_record_id' => $record->id,
                        'category_id' => $categoryIds[Category::TYPE_KNOWLEDGE][$name],
                    ]);
                }
            }

            return $record;
        };

        $directorRecord1 = $addTraining($director, 'Leadership for Multi-Center Teams', 'Leadership & Governance', '2024-07-10', '2024-07-11', 'Conducted', ['Organizer', 'Facilitator'], ['Leadership', 'Project Management'], ['Policy and Governance'], 'Internal', 'Regional', 'SDU Conference Hall', 'Leadership formation sessions for multi-center team coordinators.');
        $addTraining($director, 'Program Evaluation in Practice', 'Environmental Stewardship', '2025-11-11', '2025-11-12', 'Attended', ['Participant'], ['Program Evaluation', 'Monitoring & Evaluation'], ['Research Methods'], 'External', 'Regional', 'ADZU Main Campus');

        $carlosRecord1 = $addTraining($officeHeads['ACCA'], 'Livelihood Program Design Workshop', 'Peace Education & Advocacy', '2026-06-03', '2026-06-03', 'Conducted', ['Documenter', 'Facilitator'], ['Community Facilitation', 'Project Planning'], ['Community Development', 'Participatory Learning'], 'Internal', 'Local', 'Community Learning Center', 'Hands-on workshop on designing sustainable livelihood programs for partner communities.');
        $carlosRecord2 = $addTraining($officeHeads['ACCA'], 'Digital Records and Analytics Training', 'Leadership & Governance', '2025-08-17', '2025-08-18', 'Attended', ['Documenter'], ['Digital Records Handling', 'Data Literacy'], ['Records Management'], 'External', 'Regional', 'SDU AVR');
        $addTraining($officeHeads['ACCA'], 'Stakeholder Engagement Simulation', 'Project Management', '2024-10-04', '2024-10-04', 'Attended', ['Documenter'], ['Stakeholder Engagement'], ['Community Needs Assessment'], 'External', 'National');

        $elenaRecord1 = $addTraining($elena, 'Volunteer Coordination Fundamentals', 'Peace Education & Advocacy', '2026-08-03', '2026-08-12', 'Conducted', ['Participant', 'Organizer'], ['Volunteer Coordination', 'Community Organizing'], ['Community Development'], 'Internal', 'Local', 'Community Learning Center', 'Foundations of volunteer recruitment, scheduling, and engagement.');
        $addTraining($elena, 'Office Records Management Basics', 'Leadership & Governance', '2026-02-26', '2026-02-26', 'Attended', ['Organizer'], ['Digital Records Handling'], ['Records Management'], 'Internal', 'Local', 'SDU Training Room');
        $addTraining($elena, 'Green Office Practices Seminar', 'Environmental Stewardship', '2026-03-13', '2026-03-13', 'Attended', ['Participant'], ['Community Facilitation'], ['Environmental Policy Basics'], 'External', 'Regional', 'SDU Function Room');
        $addTraining($elena, 'Effective Communication Workshop', 'Other', '2026-04-17', '2026-04-17', 'Attended', ['Participant'], ['Public Speaking', 'Written Communication'], ['Conflict Resolution'], 'Internal', 'Local', 'SDU Conference Hall');

        $gabriel = collect($staff)->firstWhere('name', 'Gabriel H. Luna');
        $addTraining($gabriel, 'Data Privacy Orientation', 'Leadership & Governance', '2026-02-05', '2026-02-05', 'Conducted', ['Facilitator'], ['Data Literacy'], ['Data Privacy'], 'Internal', 'Local', 'SDU AVR');
        $addTraining($gabriel, 'Cybersecurity Awareness Session', 'Digital Competency', '2026-03-11', '2026-03-11', 'Conducted', ['Facilitator'], ['Digital Records Handling'], ['Data Privacy', 'Statistical Analysis'], 'Internal', 'Local', 'Computer Laboratory 2');
        $addTraining($gabriel, 'Digital Records and Analytics Training', 'Leadership & Governance', '2025-08-17', '2025-08-18', 'Attended', ['Participant'], ['Data Literacy', 'Monitoring & Evaluation'], ['Research Methods'], 'External', 'Regional', 'SDU AVR');

        $officeTrainingSeeds = [
            ['ACES', 'Angela Mae T. Ramirez', 'Community Health and Safety Orientation', 'Health and Safety', '2026-05-14', 'Attended', ['Participant'], ['Community Facilitation'], ['Community Needs Assessment']],
            ['ACES', 'Paolo Miguel C. Fernandez', 'Youth Leadership Summit', 'Leadership & Governance', '2026-05-20', 'Conducted', ['Organizer', 'Speaker'], ['Leadership', 'Public Speaking'], ['Policy and Governance']],
            ['ACLG', 'Ramon B. Villanueva', 'Local Governance and Policy Workshop', 'Leadership & Governance', '2026-04-22', 'Conducted', ['Facilitator'], ['Leadership'], ['Policy Analysis', 'Policy and Governance']],
            ['ACLG', 'Cristina P. Dela Rosa', 'Peace Education Seminar', 'Peace Education & Advocacy', '2026-03-18', 'Attended', ['Participant'], ['Peace Education', 'Facilitation'], ['Conflict Resolution']],
            ['APC', 'Kimberly Anne S. Garcia', 'Project Management Fundamentals', 'Project Management', '2026-06-12', 'Attended', ['Organizer'], ['Project Management', 'Project Planning'], ['Participatory Learning']],
            ['APC', 'Daniel P. Mendoza', 'Public Speaking and Facilitation', 'Other', '2026-02-18', 'Attended', ['Speaker'], ['Public Speaking', 'Facilitation'], ['Participatory Learning']],
            ['CCES', 'Patricia Nicole B. Ramos', 'Community Organizing Basics', 'Community Organizing', '2026-05-05', 'Attended', ['Organizer'], ['Community Organizing', 'Volunteer Coordination'], ['Community Development']],
            ['CCES', 'Erica Jane D. Castillo', 'Environmental Stewardship Forum', 'Environmental Stewardship', '2026-04-08', 'Attended', ['Participant'], ['Stakeholder Engagement'], ['Environmental Policy Basics']],
            ['ALTEC', 'Hannah Grace L. Navarro', 'Digital Competency Training', 'Digital Competency', '2026-03-03', 'Conducted', ['Facilitator'], ['Digital Records Handling', 'Data Literacy'], ['Records Management']],
            ['ALTEC', 'Jerome D. Villanueva', 'Cultural Heritage Documentation', 'Cultural Heritage & Arts', '2026-01-22', 'Attended', ['Documenter'], ['Community Facilitation'], ['Cultural Heritage Documentation']],
            ['SDU', 'Beatrice G. Solis', 'Grant Writing Workshop', 'Project Management', '2026-06-01', 'Attended', ['Organizer'], ['Grant Writing', 'Project Planning'], ['Research Methods']],
            ['SDU', 'Victoriano F. Santos', 'Human Rights Advocacy Seminar', 'Peace Education & Advocacy', '2026-04-14', 'Attended', ['Participant'], ['Peace Education'], ['Human Rights Advocacy']],
            ['SDU', 'Luzviminda M. Diaz', 'Disaster Risk Reduction Orientation', 'Health and Safety', '2026-12-12', 'Attended', ['Facilitator'], ['Community Facilitation'], ['Community Needs Assessment']],
        ];

        $staffByEmail = collect($staff)->keyBy('email');
        foreach ($officeTrainingSeeds as [$officeCode, $name, $title, $category, $start, $type, $roles, $comps, $knowledge]) {
            $user = collect($staff)->firstWhere('name', $name) ?? $officeHeads[$officeCode];
            $addTraining($user, $title, $category, $start, $start, $type, $roles, $comps, $knowledge, 'Internal', 'Local', 'ADZU Campus');
        }

        $demoFile = $seedDemoFile('certificate-sample.pdf');
        foreach ([$elenaRecord1, $carlosRecord1, $directorRecord1] as $record) {
            if (! $record->certificates()->exists()) {
                Certificate::create([
                    'training_record_id' => $record->id,
                    'file_name' => 'Certificate_of_Completion.pdf',
                    'file_reference' => $demoFile,
                    'file_size' => 2048,
                    'note' => 'Demo certificate',
                    'uploaded_at' => now(),
                ]);
            }
        }

        $evaluationSeeds = [
            [$carlosRecord1, $officeHeads['ACCA'], 24, 'Participants found the workshop practical and requested follow-up mentoring.', 'Facilitator kept the discussion focused.', 4],
            [$elenaRecord1, $officeHeads['ACCA'], 18, 'Participants appreciated the hands-on activities and clear materials.', 'Organizers managed the schedule well.', 3],
        ];

        foreach ($evaluationSeeds as [$record, $recorder, $responded, $feedback, $roleFeedback, $rating]) {
            TrainingEvaluation::firstOrCreate(
                ['training_record_id' => $record->id],
                [
                    'recorded_by' => $recorder->id,
                    'participants_responded' => $responded,
                    'feedback_summary' => $feedback,
                    'role_feedback' => $roleFeedback,
                    'overall_rating' => $rating,
                ]
            );
        }

        $seedAssignment = function (
            User $assigner,
            string $title,
            string $category,
            string $deadline,
            array $assignees,
            array $skills = [],
            string $description = '',
            string $nature = 'Internal',
            string $scope = 'Local',
            string $venue = 'SDU Training Room'
        ) use ($categoryIds, $demoFile) {
            $existing = Assignment::withTrashed()
                ->where('title', $title)
                ->where('assigned_by', $assigner->id)
                ->first();

            if ($existing) {
                return $existing;
            }

            $assignment = Assignment::create([
                'assigned_by' => $assigner->id,
                'category_id' => $categoryIds[Category::TYPE_TRAINING][$category],
                'title' => $title,
                'description' => $description ?: 'Assigned training task.',
                'deadline' => $deadline,
                'nature' => $nature,
                'scope' => $scope,
                'venue' => $venue,
            ]);

            foreach ($skills as $skill) {
                if (isset($categoryIds[Category::TYPE_COMPETENCY][$skill])) {
                    AssignmentCompetency::create([
                        'assignment_id' => $assignment->id,
                        'category_id' => $categoryIds[Category::TYPE_COMPETENCY][$skill],
                    ]);
                }
            }

            foreach ($assignees as [$user, $role, $status, $note]) {
                $assignee = AssignmentAssignee::create([
                    'assignment_id' => $assignment->id,
                    'user_id' => $user->id,
                    'role' => $role,
                    'status' => $status,
                    'status_updated_at' => $status === AssignmentAssignee::STATUS_PENDING ? null : now(),
                ]);

                if ($status === AssignmentAssignee::STATUS_COMPLETED) {
                    Certificate::create([
                        'assignment_assignee_id' => $assignee->id,
                        'file_name' => 'Assignment_Certificate.pdf',
                        'file_reference' => $demoFile,
                        'file_size' => 2048,
                        'note' => $note,
                        'uploaded_at' => now(),
                    ]);
                }
            }

            return $assignment;
        };

        $seedAssignment(
            $director,
            'Disaster Risk Reduction',
            'Health and Safety',
            now()->addDays(10)->toDateString(),
            [[$elena, 'Participant', AssignmentAssignee::STATUS_PENDING, null], [$gabriel, 'Participant', AssignmentAssignee::STATUS_PENDING, null]],
            ['Community Facilitation'],
            'Complete the required orientation and submit attendance confirmation.',
            'Internal',
            'Local',
            'ACCA Learning Hall'
        );

        $seedAssignment(
            $director,
            'Stakeholder Engagement Simulation',
            'Project Management',
            now()->subDays(12)->toDateString(),
            [[$elena, 'Participant', AssignmentAssignee::STATUS_PENDING, null]],
            ['Stakeholder Engagement', 'Project Planning'],
            'Deadline already passed — shows the derived overdue status.',
            'External',
            'National',
            'SDU Function Room'
        );

        $seedAssignment(
            $officeHeads['ACCA'],
            'Leadership for Multi-Center Teams',
            'Leadership & Governance',
            now()->addDays(5)->toDateString(),
            [[$elena, 'Participant', AssignmentAssignee::STATUS_AWAITING, null]],
            ['Leadership'],
            'Awaiting certificate upload from assignee.',
            'Internal',
            'Regional',
            'SDU Conference Hall'
        );

        $seedAssignment(
            $director,
            'Program Evaluation in Practice',
            'Environmental Stewardship',
            now()->subDays(3)->toDateString(),
            [[$elena, 'Participant', AssignmentAssignee::STATUS_COMPLETED, 'Completed with certificate.']],
            ['Program Evaluation'],
            'Completed assignment with an uploaded certificate.',
            'External',
            'Regional',
            'ADZU Main Campus'
        );

        $seedAssignment(
            $director,
            'Community Needs Assessment Workshop',
            'Community Organizing',
            now()->addDays(20)->toDateString(),
            [[$officeHeads['ACCA'], 'Participant', AssignmentAssignee::STATUS_PENDING, null]],
            ['Community Organizing'],
            'Assigned to the ACCA Office Head.',
            'Internal',
            'Local',
            'ACCA Hall'
        );

        $partnerSeeds = [
            ['Zamboanga City Disaster Risk Reduction Office', 'Local Government', 'Engr. Maria L. Santos', 'm.santos@zamboanga.gov.ph', 'ACES', now()->addDays(56), 'MOU_ZCDRRMO_2025.pdf'],
            ['PeaceBuilders Community, Inc.', 'NGO', 'Rev. Daniel R. Abubakar', 'd.abubakar@peacebuilders.org', 'ACCA', now()->addDays(180), 'MOU_PeaceBuilders_2024.pdf'],
            ['Western Mindanao State University — Extension Office', 'Academic Institution', 'Dr. Helen C. Rivera', 'h.rivera@wmsu.edu.ph', 'ACCA', now()->addDays(56), 'MOU_WMSU_Extension_2025.pdf'],
            ['Philippine Red Cross — Zamboanga Chapter', 'Humanitarian', 'Mr. Jose A. Lim', 'j.lim@redcross.org.ph', 'ACLG', now()->subDays(30), 'MOU_PRC_Zamboanga_2025.pdf'],
            ['Department of Social Welfare and Development — FO IX', 'National Government', 'Ms. Ana Belinda T. Gomez', 'ab.gomez@dswd.gov.ph', 'SDU', now()->subDays(260), 'MOU_DSWD_FO9_2024.pdf'],
        ];

        foreach ($partnerSeeds as $index => [$name, $type, $contact, $email, $leadOffice, $expiry, $docName]) {
            $partner = PartnerInstitution::firstOrCreate(
                ['name' => $name],
                [
                    'lead_office_id' => $officeModels[$leadOffice]->id,
                    'created_by' => $director->id,
                    'type' => $type,
                    'contact_person' => $contact,
                    'email' => $email,
                    'phone' => '+63 62 991 000'.$index,
                    'expiry_date' => $expiry->toDateString(),
                    'signed_by' => 'SDU Director',
                ]
            );

            if (! $partner->agreements()->exists()) {
                $path = $seedDemoFile('partner-'.$docName);
                PartnerAgreement::create([
                    'partner_id' => $partner->id,
                    'file_name' => $docName,
                    'file_reference' => $path,
                    'uploaded_at' => now(),
                ]);
            }

            PartnerContribution::firstOrCreate(
                ['partner_id' => $partner->id, 'period_label' => '2025-2026'],
                [
                    'period_type' => 'Yearly',
                    'training_count' => 3 + $index,
                    'staff_reached' => 25 + ($index * 8),
                    'description' => 'Training and community engagement contributions for the academic year.',
                ]
            );
        }

        $notificationSeeds = [
            [$director, 'announcement', 'Welcome to SDU-STMS', 'All staff and office heads are invited to keep their training records updated.', 'all_users', null, null],
            [$director, 'announcement', 'Submit pending certificates', 'Please upload completion certificates for all assigned trainings.', 'all_staff', null, null],
            [$director, 'announcement', 'Office head meeting', 'Monthly office head coordination meeting this Friday at the SDU Conference Hall.', 'all_office_heads', null, null],
            [null, 'account_status', 'New account request', 'Juan Dela Cruz (juan.delacruz@adzu.edu.ph) requested access for ACCA.', 'director', null, null],
            [$officeHeads['ACCA'], 'assignment', 'New training assignment', 'Elena Mae R. Castro was assigned to Disaster Risk Reduction.', 'office_staff', null, $officeModels['ACCA']->id],
        ];

        foreach ($notificationSeeds as [$sender, $type, $title, $message, $scope, $userId, $officeId]) {
            Notification::firstOrCreate(
                ['title' => $title, 'message' => $message],
                [
                    'sender_id' => $sender?->id,
                    'type' => $type,
                    'recipient_scope' => $scope,
                    'recipient_user_id' => $userId,
                    'recipient_office_id' => $officeId,
                ]
            );
        }

        $historySeeds = [
            [$director, 'exported-report', 'Exported SDU staff training participation summary (Academic Year 2025-2026).', now()->subDays(2)],
            [$director, 'catalog-change', 'Added training category Digital Competency.', now()->subDays(4)],
            [$director, 'account-approval', 'Approved account for Carlos Miguel V. Tingson (ACCA).', now()->subDays(6)],
            [$director, 'assignment', 'Created assignment Disaster Risk Reduction for ACCA staff.', now()->subDays(3)],
            [$officeHeads['ACCA'], 'exported-report', 'Exported ACCA staff directory (Academic Year 2025-2026).', now()->subDays(1)],
            [$officeHeads['ACCA'], 'evaluation', 'Recorded evaluation for Livelihood Program Design Workshop.', now()->subDays(2)],
            [$officeHeads['ACCA'], 'assignment', 'Created assignment Leadership for Multi-Center Teams for ACCA staff.', now()->subDays(4)],
            [$elena, 'training-record', 'Recorded training Volunteer Coordination Fundamentals.', now()->subDays(1)],
            [$elena, 'certificate-upload', 'Uploaded certificate for Program Evaluation in Practice.', now()->subDays(1)],
            [$elena, 'profile-update', 'Updated profile contact details.', now()->subDays(3)],
        ];

        foreach ($historySeeds as [$user, $type, $summary, $createdAt]) {
            $existing = ActionHistory::where('user_id', $user->id)
                ->where('action_type', $type)
                ->where('summary', $summary)
                ->first();

            if (! $existing) {
                $history = ActionHistory::create([
                    'user_id' => $user->id,
                    'action_type' => $type,
                    'summary' => $summary,
                ]);
                $history->created_at = $createdAt;
                $history->saveQuietly();
            }
        }
    }
}
