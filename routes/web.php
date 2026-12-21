<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CompetencyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\TrainingRecordController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/keep-alive', function () {
    try {
        DB::select('select 1');

        return response('ok', 200);
    } catch (Throwable $exception) {
        return response('database unavailable', 503);
    }
})->name('keep-alive');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->dashboardRoute());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/superadmin', [SuperAdminController::class, 'showLogin'])->name('superadmin.login');
Route::post('/superadmin/login', [SuperAdminController::class, 'login'])->name('superadmin.login.submit');
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/accounts', [SuperAdminController::class, 'accounts'])->name('accounts');
    Route::patch('/accounts/{user}/password', [SuperAdminController::class, 'updatePassword'])->whereNumber('user')->name('accounts.password');
    Route::post('/purge-demo-data', [SuperAdminController::class, 'purgeDemoData'])->name('purge-demo-data');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [NotificationController::class, 'send'])->name('notifications.send');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
});

Route::middleware(['auth', 'role:unit_director'])->prefix('unit-director')->name('unit-director.')->group(function () {
    Route::redirect('/', '/unit-director/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'director'])->name('dashboard');
    Route::get('/directories', [DirectoryController::class, 'director'])->name('directories');
    Route::get('/find-staff-competency', [CompetencyController::class, 'findStaff'])->name('find-staff-competency');

    Route::get('/partners', [PartnerController::class, 'directorIndex'])->name('partners');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::delete('/partners/contributions/{contribution}', [PartnerController::class, 'destroyContribution'])->whereNumber('contribution')->name('partners.contributions.destroy');
    Route::post('/partners/{partner}/contributions', [PartnerController::class, 'storeContribution'])->whereNumber('partner')->name('partners.contributions.store');
    Route::match(['put', 'patch'], '/partners/{partner}', [PartnerController::class, 'update'])->whereNumber('partner')->name('partners.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->whereNumber('partner')->name('partners.destroy');

    Route::get('/pending-approvals', [AccountController::class, 'index'])->name('pending-approvals');
    Route::post('/accounts/{account}/approve', [AccountController::class, 'approve'])->whereNumber('account')->name('accounts.approve');
    Route::post('/accounts/{account}/reject', [AccountController::class, 'reject'])->whereNumber('account')->name('accounts.reject');
    Route::post('/accounts/{account}/assign', [AccountController::class, 'assignTraining'])->whereNumber('account')->name('accounts.assign');
    Route::delete('/accounts/{account}', [AccountController::class, 'remove'])->whereNumber('account')->name('accounts.remove');

    Route::get('/training-assignments', [AssignmentController::class, 'directorIndex'])->name('training-assignments');
    Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->whereNumber('assignment')->name('assignments.destroy');

    Route::get('/trainings', [TrainingRecordController::class, 'directorIndex'])->name('trainings');
    Route::post('/trainings', [TrainingRecordController::class, 'store'])->name('trainings.store');
    Route::match(['put', 'patch'], '/trainings/{trainingRecord}', [TrainingRecordController::class, 'update'])->whereNumber('trainingRecord')->name('trainings.update');
    Route::delete('/trainings/{trainingRecord}', [TrainingRecordController::class, 'destroy'])->whereNumber('trainingRecord')->name('trainings.destroy');
    Route::post('/trainings/{trainingRecord}/certificate', [TrainingRecordController::class, 'uploadCertificate'])->whereNumber('trainingRecord')->name('trainings.certificate');

    Route::get('/evaluations', [EvaluationController::class, 'directorIndex'])->name('evaluations');
    Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');

    Route::redirect('/catalogs', '/unit-director/catalogs/training-categories')->name('catalogs');
    Route::get('/catalogs/training-categories', [CatalogController::class, 'index'])->defaults('section', 'training-categories')->name('catalogs.training-categories');
    Route::get('/catalogs/knowledge-categories', [CatalogController::class, 'index'])->defaults('section', 'knowledge-categories')->name('catalogs.knowledge-categories');
    Route::get('/catalogs/competencies', [CatalogController::class, 'index'])->defaults('section', 'competencies')->name('catalogs.competencies');
    Route::post('/catalogs/{section}', [CatalogController::class, 'store'])->whereIn('section', ['training-categories', 'knowledge-categories', 'competencies'])->name('catalogs.store');
    Route::match(['put', 'patch'], '/catalogs/{section}/{category}', [CatalogController::class, 'update'])->whereIn('section', ['training-categories', 'knowledge-categories', 'competencies'])->whereNumber('category')->name('catalogs.update');

    Route::get('/reports', [ReportController::class, 'director'])->name('reports');
    Route::get('/reports/export/{format?}', [ReportController::class, 'export'])->whereIn('format', ['csv', 'xls', 'xlsx'])->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::post('/reports/clear', [ReportController::class, 'clear'])->name('reports.clear');
    Route::get('/reports/recycle', [ReportController::class, 'recycle'])->name('reports.recycle');
    Route::delete('/reports/recycle', [ReportController::class, 'emptyRecycle'])->name('reports.recycle.empty');
    Route::post('/reports/recycle/{id}/restore', [ReportController::class, 'restore'])->whereNumber('id')->name('reports.recycle.restore');
    Route::delete('/reports/recycle/{id}', [ReportController::class, 'destroyTrashed'])->whereNumber('id')->name('reports.recycle.delete');

    Route::get('/profile', [ProfileController::class, 'director'])->name('profile');
});

Route::middleware(['auth', 'role:office_head'])->prefix('office-head')->name('office-head.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'officeHead'])->name('dashboard');
    Route::get('/directories', [DirectoryController::class, 'officeHead'])->name('directories');
    Route::get('/staff-competencies', [CompetencyController::class, 'staffCompetencies'])->name('staff-competencies');

    Route::get('/partners', [PartnerController::class, 'officeHeadIndex'])->name('partners');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partners.store');
    Route::delete('/partners/contributions/{contribution}', [PartnerController::class, 'destroyContribution'])->whereNumber('contribution')->name('partners.contributions.destroy');
    Route::post('/partners/{partner}/contributions', [PartnerController::class, 'storeContribution'])->whereNumber('partner')->name('partners.contributions.store');
    Route::match(['put', 'patch'], '/partners/{partner}', [PartnerController::class, 'update'])->whereNumber('partner')->name('partners.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'destroy'])->whereNumber('partner')->name('partners.destroy');

    Route::get('/trainings', [TrainingRecordController::class, 'officeHeadIndex'])->name('trainings');
    Route::post('/trainings', [TrainingRecordController::class, 'store'])->name('trainings.store');
    Route::match(['put', 'patch'], '/trainings/{trainingRecord}', [TrainingRecordController::class, 'update'])->whereNumber('trainingRecord')->name('trainings.update');
    Route::delete('/trainings/{trainingRecord}', [TrainingRecordController::class, 'destroy'])->whereNumber('trainingRecord')->name('trainings.destroy');
    Route::post('/trainings/{trainingRecord}/certificate', [TrainingRecordController::class, 'uploadCertificate'])->whereNumber('trainingRecord')->name('trainings.certificate');

    Route::post('/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('/assignments/{assignment}', [AssignmentController::class, 'destroy'])->whereNumber('assignment')->name('assignments.destroy');
    Route::post('/assignments/{assignee}/mark-done', [AssignmentController::class, 'markDone'])->whereNumber('assignee')->name('assignments.mark-done');
    Route::post('/assignments/{assignee}/cancel', [AssignmentController::class, 'cancel'])->whereNumber('assignee')->name('assignments.cancel');
    Route::post('/assignments/{assignee}/certificate', [AssignmentController::class, 'uploadCertificate'])->whereNumber('assignee')->name('assignments.certificate');

    Route::get('/evaluations', [EvaluationController::class, 'officeHeadIndex'])->name('evaluations');
    Route::post('/evaluations', [EvaluationController::class, 'store'])->name('evaluations.store');

    Route::get('/my-competencies', [CompetencyController::class, 'officeHeadMyCompetencies'])->name('my-competencies');

    Route::get('/reports', [ReportController::class, 'officeHead'])->name('reports');
    Route::get('/reports/export/{format?}', [ReportController::class, 'export'])->whereIn('format', ['csv', 'xls', 'xlsx'])->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::post('/reports/clear', [ReportController::class, 'clear'])->name('reports.clear');
    Route::get('/reports/recycle', [ReportController::class, 'recycle'])->name('reports.recycle');
    Route::delete('/reports/recycle', [ReportController::class, 'emptyRecycle'])->name('reports.recycle.empty');
    Route::post('/reports/recycle/{id}/restore', [ReportController::class, 'restore'])->whereNumber('id')->name('reports.recycle.restore');
    Route::delete('/reports/recycle/{id}', [ReportController::class, 'destroyTrashed'])->whereNumber('id')->name('reports.recycle.delete');

    Route::get('/profile', [ProfileController::class, 'officeHead'])->name('profile');
});

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'staff'])->name('dashboard');

    Route::get('/my-trainings', [TrainingRecordController::class, 'staffIndex'])->name('my-trainings');
    Route::post('/trainings', [TrainingRecordController::class, 'store'])->name('trainings.store');
    Route::match(['put', 'patch'], '/trainings/{trainingRecord}', [TrainingRecordController::class, 'update'])->whereNumber('trainingRecord')->name('trainings.update');
    Route::delete('/trainings/{trainingRecord}', [TrainingRecordController::class, 'destroy'])->whereNumber('trainingRecord')->name('trainings.destroy');
    Route::post('/trainings/{trainingRecord}/certificate', [TrainingRecordController::class, 'uploadCertificate'])->whereNumber('trainingRecord')->name('trainings.certificate');

    Route::post('/assignments/{assignee}/mark-done', [AssignmentController::class, 'markDone'])->whereNumber('assignee')->name('assignments.mark-done');
    Route::post('/assignments/{assignee}/cancel', [AssignmentController::class, 'cancel'])->whereNumber('assignee')->name('assignments.cancel');
    Route::post('/assignments/{assignee}/certificate', [AssignmentController::class, 'uploadCertificate'])->whereNumber('assignee')->name('assignments.certificate');

    Route::get('/my-evaluations', [EvaluationController::class, 'staffIndex'])->name('my-evaluations');
    Route::get('/my-competencies', [CompetencyController::class, 'staffMyCompetencies'])->name('my-competencies');

    Route::get('/reports', [ReportController::class, 'staff'])->name('reports');
    Route::get('/reports/export/{format?}', [ReportController::class, 'export'])->whereIn('format', ['csv', 'xls', 'xlsx'])->name('reports.export');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::post('/reports/clear', [ReportController::class, 'clear'])->name('reports.clear');
    Route::get('/reports/recycle', [ReportController::class, 'recycle'])->name('reports.recycle');
    Route::delete('/reports/recycle', [ReportController::class, 'emptyRecycle'])->name('reports.recycle.empty');
    Route::post('/reports/recycle/{id}/restore', [ReportController::class, 'restore'])->whereNumber('id')->name('reports.recycle.restore');
    Route::delete('/reports/recycle/{id}', [ReportController::class, 'destroyTrashed'])->whereNumber('id')->name('reports.recycle.delete');

    Route::get('/profile', [ProfileController::class, 'staff'])->name('profile');
});
