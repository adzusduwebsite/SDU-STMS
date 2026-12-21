<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentAssignee;
use App\Models\Category;
use App\Models\Office;
use App\Models\PartnerInstitution;
use App\Models\TrainingRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('public');
    }

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_auth_pages_and_role_redirects(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();

        $this->post('/login', ['email' => 'director@adzu.edu.ph', 'password' => 'password'])
            ->assertRedirect(route('unit-director.dashboard'));

        $this->post('/logout');
        $this->post('/login', ['email' => 'officehead@adzu.edu.ph', 'password' => 'password'])
            ->assertRedirect(route('office-head.dashboard'));

        $this->post('/logout');
        $this->post('/login', ['email' => 'staff@adzu.edu.ph', 'password' => 'password'])
            ->assertRedirect(route('staff.dashboard'));
    }

    public function test_login_gate_and_registration_approval_flow(): void
    {
        $this->post('/login', ['email' => 'juan.delacruz@adzu.edu.ph', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->post('/register', [
            'full_name' => 'New Staff User',
            'email' => 'new.staff@adzu.edu.ph',
            'password' => 'password123',
            'office' => 'ACCA',
        ])->assertRedirect(route('login'));

        $newUser = User::where('email', 'new.staff@adzu.edu.ph')->firstOrFail();
        $this->assertSame(User::STATUS_PENDING, $newUser->status);

        $director = $this->user('director@adzu.edu.ph');
        $this->actingAs($director)->postJson(route('unit-director.accounts.approve', $newUser))
            ->assertOk()
            ->assertJsonPath('account.name', 'New Staff User');

        $this->assertSame(User::STATUS_ACTIVE, $newUser->fresh()->status);

        $this->post('/logout');
        $this->post('/login', ['email' => 'new.staff@adzu.edu.ph', 'password' => 'password123'])
            ->assertRedirect(route('staff.dashboard'));
    }

    public function test_rejected_account_shows_reason_and_cannot_login(): void
    {
        $staff = User::create([
            'office_id' => Office::where('code', 'ACCA')->value('id'),
            'name' => 'Reject Me',
            'email' => 'reject.me@adzu.edu.ph',
            'password' => 'password123',
            'role' => User::ROLE_STAFF,
            'status' => User::STATUS_PENDING,
        ]);

        $director = $this->user('director@adzu.edu.ph');
        $this->actingAs($director)->postJson(route('unit-director.accounts.reject', $staff), [
            'reason' => 'Other',
            'notes' => 'Not authorized',
        ])->assertOk();

        $this->assertSame(User::STATUS_REJECTED, $staff->fresh()->status);
        $this->assertStringContainsString('Not authorized', $staff->fresh()->rejection_reason);

        $this->post('/logout');
        $this->post('/login', ['email' => 'reject.me@adzu.edu.ph', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
    }

    public function test_role_pages_render_for_seeded_users(): void
    {
        $director = $this->user('director@adzu.edu.ph');
        foreach ([
            'unit-director.dashboard',
            'unit-director.directories',
            'unit-director.find-staff-competency',
            'unit-director.partners',
            'unit-director.pending-approvals',
            'unit-director.training-assignments',
            'unit-director.trainings',
            'unit-director.evaluations',
            'unit-director.catalogs.training-categories',
            'unit-director.catalogs.knowledge-categories',
            'unit-director.catalogs.competencies',
            'unit-director.reports',
            'unit-director.profile',
        ] as $routeName) {
            $this->actingAs($director)->get(route($routeName))->assertOk();
        }

        $head = $this->user('officehead@adzu.edu.ph');
        foreach ([
            'office-head.dashboard',
            'office-head.directories',
            'office-head.staff-competencies',
            'office-head.partners',
            'office-head.trainings',
            'office-head.evaluations',
            'office-head.my-competencies',
            'office-head.reports',
            'office-head.profile',
        ] as $routeName) {
            $this->actingAs($head)->get(route($routeName))->assertOk();
        }

        $staff = $this->user('staff@adzu.edu.ph');
        foreach ([
            'staff.dashboard',
            'staff.my-trainings',
            'staff.my-evaluations',
            'staff.my-competencies',
            'staff.reports',
            'staff.profile',
        ] as $routeName) {
            $this->actingAs($staff)->get(route($routeName))->assertOk();
        }
    }

    public function test_rbac_blocks_cross_role_access(): void
    {
        $staff = $this->user('staff@adzu.edu.ph');
        $this->actingAs($staff)->get('/unit-director/dashboard')->assertForbidden();
        $this->actingAs($staff)->get('/office-head/dashboard')->assertForbidden();

        $head = $this->user('officehead@adzu.edu.ph');
        $this->actingAs($head)->get('/unit-director/dashboard')->assertForbidden();
        $this->actingAs($head)->get('/staff/dashboard')->assertForbidden();
    }

    public function test_training_record_crud_and_tags(): void
    {
        $staff = $this->user('staff@adzu.edu.ph');

        $this->actingAs($staff)->postJson(route('staff.trainings.store'), [
            'trainingName' => 'Test Training Record',
            'trainingVenue' => 'Test Hall',
            'trainingStartDate' => '2026-11-01',
            'trainingEndDate' => '2026-11-02',
            'trainingNature' => 'Internal',
            'trainingScope' => 'Local',
            'trainingCategory' => 'Leadership & Governance',
            'trainingRecordType' => 'Attended',
            'trainingDescription' => 'Test description',
            'roles' => ['Participant', 'Documenter'],
            'competencies' => ['Leadership'],
            'knowledge' => ['Records Management'],
        ])->assertOk()->assertJsonStructure(['id']);

        $record = TrainingRecord::where('title', 'Test Training Record')->firstOrFail();
        $this->assertSame(2, $record->roles()->count());
        $this->assertSame(2, $record->tags()->count());

        $this->actingAs($staff)->postJson(route('staff.trainings.store'), [
            'trainingName' => 'Test Training Record',
            'trainingVenue' => 'Test Hall',
            'trainingStartDate' => '2026-11-01',
            'trainingEndDate' => '2026-11-02',
            'trainingNature' => 'Internal',
            'trainingScope' => 'Local',
            'trainingCategory' => 'Leadership & Governance',
            'trainingRecordType' => 'Attended',
            'roles' => ['Participant'],
        ])->assertStatus(422);

        $this->actingAs($staff)->putJson(route('staff.trainings.update', $record), [
            'trainingName' => 'Updated Training Record',
            'trainingVenue' => 'Test Hall',
            'trainingStartDate' => '2026-11-01',
            'trainingEndDate' => '2026-11-03',
            'trainingNature' => 'External',
            'trainingScope' => 'Regional',
            'trainingCategory' => 'Leadership & Governance',
            'trainingRecordType' => 'Conducted',
            'roles' => ['Organizer'],
        ])->assertOk();

        $record->refresh();
        $this->assertSame('Updated Training Record', $record->title);
        $this->assertSame(1, $record->roles()->count());

        $this->actingAs($staff)->post(route('staff.trainings.certificate', $record), [
            'file' => UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertSame(1, $record->certificates()->count());

        $this->actingAs($staff)->deleteJson(route('staff.trainings.destroy', $record))->assertOk();
        $this->assertSoftDeleted('training_records', ['id' => $record->id]);
    }

    public function test_assignment_status_flow_and_overdue_derivation(): void
    {
        $director = $this->user('director@adzu.edu.ph');
        $staff = $this->user('staff@adzu.edu.ph');

        $response = $this->actingAs($director)->postJson(route('unit-director.assignments.store'), [
            'title' => 'Test Assignment Flow',
            'description' => 'Complete the assigned training.',
            'category' => 'Leadership & Governance',
            'deadline' => now()->addDays(5)->toDateString(),
            'nature' => 'Internal',
            'scope' => 'Local',
            'venue' => 'SDU Hall',
            'skills' => ['Leadership'],
            'staff' => [['user_id' => $staff->id, 'role' => 'Participant']],
        ])->assertOk();

        $assignment = Assignment::findOrFail($response->json('id'));
        $assignee = AssignmentAssignee::where('assignment_id', $assignment->id)->firstOrFail();

        $this->actingAs($staff)->postJson(route('staff.assignments.mark-done', $assignee))->assertOk();
        $this->assertSame(AssignmentAssignee::STATUS_AWAITING, $assignee->fresh()->status);

        $this->actingAs($staff)->post(route('staff.assignments.certificate', $assignee), [
            'file' => UploadedFile::fake()->create('assignment-certificate.pdf', 100, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk();

        $assignee->refresh();
        $this->assertSame(AssignmentAssignee::STATUS_COMPLETED, $assignee->status);
        $this->assertNotNull($assignee->certificate);

        $overdueAssignment = Assignment::create([
            'assigned_by' => $director->id,
            'category_id' => Category::ofType(Category::TYPE_TRAINING)->value('id'),
            'title' => 'Overdue Test Assignment',
            'description' => 'Overdue',
            'deadline' => now()->subDays(10)->toDateString(),
            'nature' => 'Internal',
            'scope' => 'Local',
            'venue' => 'SDU Hall',
        ]);
        $overdueAssignee = AssignmentAssignee::create([
            'assignment_id' => $overdueAssignment->id,
            'user_id' => $staff->id,
            'role' => 'Participant',
            'status' => AssignmentAssignee::STATUS_PENDING,
        ]);

        $this->assertSame(AssignmentAssignee::STATUS_OVERDUE, $overdueAssignee->effectiveStatus());
    }

    public function test_evaluations_only_for_conducted_and_scoped_to_office(): void
    {
        $director = $this->user('director@adzu.edu.ph');
        $head = $this->user('officehead@adzu.edu.ph');

        $attended = TrainingRecord::where('record_type', 'Attended')->firstOrFail();
        $this->actingAs($director)->postJson(route('unit-director.evaluations.store'), [
            'training_record_id' => $attended->id,
            'participants_responded' => 5,
            'feedback_summary' => 'Not allowed',
        ])->assertStatus(422);

        $conducted = TrainingRecord::where('record_type', 'Conducted')->firstOrFail();
        $this->actingAs($director)->postJson(route('unit-director.evaluations.store'), [
            'training_record_id' => $conducted->id,
            'participants_responded' => 10,
            'feedback_summary' => 'Good feedback',
            'role_feedback' => 'Facilitator was clear',
            'overall_rating' => 4,
        ])->assertOk();

        $this->assertDatabaseHas('training_evaluations', [
            'training_record_id' => $conducted->id,
            'participants_responded' => 10,
            'overall_rating' => 4,
        ]);

        $sduConducted = TrainingRecord::where('record_type', 'Conducted')
            ->whereHas('user', fn ($q) => $q->whereRelation('office', 'code', 'SDU'))
            ->first();

        if ($sduConducted) {
            $this->actingAs($head)->postJson(route('office-head.evaluations.store'), [
                'training_record_id' => $sduConducted->id,
                'participants_responded' => 5,
                'feedback_summary' => 'Out of scope',
            ])->assertForbidden();
        }
    }

    public function test_reports_export_and_print(): void
    {
        $director = $this->user('director@adzu.edu.ph');

        $this->actingAs($director)->get(route('unit-director.reports.export', ['format' => 'csv']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->actingAs($director)->get(route('unit-director.reports.export', ['format' => 'xls']))
            ->assertOk()
            ->assertSee('Ateneo de Zamboanga University')
            ->assertSee('Social Development Unit — STMS');

        $this->actingAs($director)->get(route('unit-director.reports.print'))
            ->assertOk()
            ->assertSee('Ateneo de Zamboanga University')
            ->assertSee('Social Development Unit — STMS');
    }

    public function test_notifications_and_partner_scoping(): void
    {
        $director = $this->user('director@adzu.edu.ph');
        $head = $this->user('officehead@adzu.edu.ph');

        $this->actingAs($director)->postJson(route('notifications.send'), [
            'recipients' => 'all',
            'title' => 'Test Announcement',
            'message' => 'Hello staff',
        ])->assertOk();

        $this->actingAs($head)->getJson(route('notifications.index'))
            ->assertOk()
            ->assertJsonFragment(['title' => 'Test Announcement']);

        $otherOfficePartner = PartnerInstitution::whereHas('leadOffice', fn ($q) => $q->where('code', 'ACES'))->first();
        if ($otherOfficePartner) {
            $this->actingAs($head)->deleteJson(route('office-head.partners.destroy', $otherOfficePartner))
                ->assertForbidden();
        }

        $this->actingAs($director)->post(route('unit-director.partners.store'), [
            'name' => 'Test Partner Org',
            'type' => 'NGO',
            'office' => 'ACCA',
            'contact_name' => 'Test Contact',
            'contact_email' => 'contact@test.org',
            'expires' => now()->addDays(30)->toDateString(),
            'files' => [UploadedFile::fake()->create('mou.pdf', 100, 'application/pdf')],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->assertDatabaseHas('partner_institutions', ['name' => 'Test Partner Org']);
    }

    public function test_report_clear_and_recycle_bin(): void
    {
        $director = $this->user('director@adzu.edu.ph');

        $this->actingAs($director)->postJson(route('unit-director.reports.clear'), ['type' => 'exported-report'])
            ->assertOk()
            ->assertJsonStructure(['message', 'count']);

        $this->assertSoftDeleted('action_history', ['action_type' => 'exported-report']);

        $recycle = $this->actingAs($director)->getJson(route('unit-director.reports.recycle'))
            ->assertOk()
            ->json('items');

        $this->assertNotEmpty($recycle);

        $this->actingAs($director)->postJson(route('unit-director.reports.recycle.restore', ['id' => $recycle[0]['id']]))
            ->assertOk();
        $this->assertDatabaseHas('action_history', ['id' => $recycle[0]['id'], 'deleted_at' => null]);

        $this->actingAs($director)->deleteJson(route('unit-director.reports.recycle', ['id' => $recycle[1]['id']]))
            ->assertOk();
    }

    public function test_superadmin_login_and_password_reset(): void
    {
        $this->get('/superadmin')->assertOk();

        $this->post('/superadmin/login', ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');

        $this->post('/superadmin/login', ['password' => '1adzusdustms!321'])
            ->assertRedirect(route('superadmin.accounts'));

        $superAdmin = User::where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $this->actingAs($superAdmin)->get(route('superadmin.accounts'))
            ->assertOk()
            ->assertSee('Account Management')
            ->assertSee('director@adzu.edu.ph');

        $staff = $this->user('staff@adzu.edu.ph');

        $this->actingAs($superAdmin)->patchJson(route('superadmin.accounts.password', $staff), [
            'new_password' => 'newpassword123',
            'new_password_confirmation' => 'newpassword123',
        ])->assertOk();

        $this->assertTrue(Hash::check('newpassword123', $staff->fresh()->password));

        $this->post('/logout');
        $this->post('/login', ['email' => 'staff@adzu.edu.ph', 'password' => 'newpassword123'])
            ->assertRedirect(route('staff.dashboard'));

        $this->post('/logout');
        $this->actingAs($staff)->get('/superadmin/accounts')->assertForbidden();
    }

    public function test_purge_demo_data_keeps_core_and_superadmin(): void
    {
        $this->artisan('stms:purge-demo-data', ['--force' => true])->assertSuccessful();

        $this->assertDatabaseCount('training_records', 0);
        $this->assertDatabaseCount('assignments', 0);
        $this->assertDatabaseCount('partner_institutions', 0);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('action_history', 0);
        $this->assertDatabaseCount('offices', 7);
        $this->assertGreaterThan(0, Category::count());
        $this->assertDatabaseHas('users', ['role' => User::ROLE_SUPER_ADMIN]);
        $this->assertSame(0, User::where('role', '!=', User::ROLE_SUPER_ADMIN)->count());
    }

    public function test_catalog_crud(): void
    {
        $director = $this->user('director@adzu.edu.ph');

        $response = $this->actingAs($director)->postJson(route('unit-director.catalogs.store', ['section' => 'training-categories']), [
            'name' => 'Test Category',
        ])->assertOk();

        $id = $response->json('item.id');

        $this->actingAs($director)->patchJson(route('unit-director.catalogs.update', ['section' => 'training-categories', 'category' => $id]), [
            'name' => 'Renamed Category',
            'is_active' => false,
        ])->assertOk();

        $this->assertDatabaseHas('categories', [
            'id' => $id,
            'name' => 'Renamed Category',
            'is_active' => false,
        ]);
    }
}
