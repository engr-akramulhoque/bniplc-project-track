<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Projects\ProjectController;
use App\Http\Controllers\Projects\ProjectDocumentController;
use App\Http\Controllers\Milestones\MilestoneController;
use App\Http\Controllers\Updates\UpdateController;
use App\Http\Controllers\DailyReports\DailyReportController;
use App\Http\Controllers\Documents\DocumentController;
use App\Http\Controllers\Deadlines\DeadlineExtensionController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Audit\AuditLogController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Notifications\NotificationCenterController;
use App\Http\Controllers\PublicPortal\HomeController;
use App\Http\Controllers\PublicPortal\ProjectController as PublicProjectController;
use App\Http\Controllers\PublicPortal\UpdateController as PublicUpdateController;

// Public Homepage
Route::get('/', [HomeController::class, 'index'])
    ->name('public.home');

// Public Projects Directory
Route::get('/ongoing/projects', [PublicProjectController::class, 'index'])
    ->name('public.projects.index');

// Public Project Cover
Route::get('/projects/{project:slug}/cover', [PublicProjectController::class, 'cover'])
    ->name('public.projects.cover');

// Public Project Details
Route::get('/projects/{project:slug}', [PublicProjectController::class, 'show'])
    ->name('public.projects.show');

// Public Updates Journal
Route::get('/recent/updates', [PublicUpdateController::class, 'index'])
    ->name('public.updates.index');

// Public Update Details
Route::get('/updates/{update}', [PublicUpdateController::class, 'show'])
    ->name('public.updates.show');

// Public Progress Photos
Route::get('/public-progress-photos/{report}', [PublicUpdateController::class, 'photo'])
    ->name('public.updates.photo');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::prefix('audit-logs')->name('audit-logs.')->middleware('permission:audit_logs.view')->group(function () {
        Route::get('/', [AuditLogController::class, 'index'])->name('index');
        Route::get('/export', [AuditLogController::class, 'export'])->middleware('permission:audit_logs.export')->name('export');
    });

    Route::prefix('reports')->name('reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/', [\App\Http\Controllers\Reports\ReportController::class, 'index'])->name('index');
        Route::get('/export/{format}', [\App\Http\Controllers\Reports\ReportController::class, 'export'])->middleware('permission:reports.export')->name('export');
    });

    Route::get('/milestones', [MilestoneController::class, 'index'])->middleware('permission:milestones.view')->name('milestones.index');

    Route::prefix('deadline-extensions')->name('deadline-extensions.')->group(function () {
        Route::get('/', [DeadlineExtensionController::class, 'index'])->middleware('permission:deadline_extensions.view')->name('index');
        Route::get('/{extension}', [DeadlineExtensionController::class, 'show'])->middleware('permission:deadline_extensions.view')->name('show');
        Route::post('/{extension}/approve', [DeadlineExtensionController::class, 'approve'])->middleware('permission:deadline_extensions.review')->name('approve');
        Route::post('/{extension}/reject', [DeadlineExtensionController::class, 'reject'])->middleware('permission:deadline_extensions.review')->name('reject');
    });
    Route::get('/updates', [UpdateController::class, 'index'])->middleware('permission:updates.view')->name('updates.index');

    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationCenterController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationCenterController::class, 'readAll'])->name('read-all');
        Route::post('/{id}/read', [NotificationCenterController::class, 'read'])->name('read');
        Route::get('/preferences', [NotificationCenterController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [NotificationCenterController::class, 'updatePreferences'])->name('preferences.update');
    });
    Route::prefix('admin/roles')->name('admin.roles.')->group(function () {
        Route::get('/', [RolePermissionController::class, 'index'])->middleware('permission:roles.view|roles.create|roles.update|roles.delete')->name('index');
        Route::post('/', [RolePermissionController::class, 'store'])->middleware('permission:roles.create')->name('store');
        Route::put('/{role}', [RolePermissionController::class, 'update'])->middleware('permission:roles.update')->name('update');
        Route::delete('/{role}', [RolePermissionController::class, 'destroy'])->middleware('permission:roles.delete')->name('destroy');
    });

    Route::prefix('admin/settings')->name('admin.settings.')->group(function () {
        Route::get('/', [SystemSettingsController::class, 'index'])->middleware('permission:settings.view|settings.manage')->name('index');
        Route::put('/', [SystemSettingsController::class, 'update'])->middleware('permission:settings.manage')->name('update');
        Route::get('/roles', [SystemSettingsController::class, 'roles'])->middleware('permission:roles.view|roles.update')->name('roles');
        Route::put('/roles/{role}', [RolePermissionController::class, 'update'])->middleware('permission:roles.update')->name('roles.update');
        Route::post('/backup', [SystemSettingsController::class, 'backup'])->middleware('permission:backups.manage')->name('backup');
        Route::get('/backup/{filename}', [SystemSettingsController::class, 'downloadBackup'])->middleware('permission:backups.manage')->name('backup.download');
    });

    Route::prefix('admin/notifications')->name('admin.notifications.')->middleware('permission:notifications.manage')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\Notifications\NotificationAdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [\App\Http\Controllers\Notifications\NotificationAdminController::class, 'updateSettings'])->name('settings.update');
        Route::get('/email-logs', [\App\Http\Controllers\Notifications\NotificationAdminController::class, 'logs'])->name('logs');
    });

    Route::prefix('director-feedback')->name('director-feedback.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'index'])->middleware('permission:director_feedback.view')->name('index');
        Route::get('/updates/{update}/create', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'create'])->middleware('permission:director_feedback.create')->name('create');
        Route::post('/updates/{update}', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'store'])->middleware('permission:director_feedback.create')->name('store');
        Route::get('/{feedback}', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'show'])->middleware('permission:director_feedback.view')->name('show');
        Route::post('/{feedback}/replies', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'reply'])->middleware('permission:director_feedback.respond')->name('reply');
        Route::post('/{feedback}/resolve', [\App\Http\Controllers\Feedback\DirectorFeedbackController::class, 'resolve'])->middleware('permission:director_feedback.resolve|director_feedback.manage')->name('resolve');
    });

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->middleware('permission:documents.view|documents.manage')->name('index');
        Route::post('/attach/{type}/{id}', [DocumentController::class, 'store'])->whereNumber('id')->middleware('permission:documents.upload|documents.manage')->name('store');
        Route::get('/{document}/preview', [DocumentController::class, 'preview'])->middleware('permission:documents.view|documents.manage')->name('preview');
        Route::get('/{document}/download', [DocumentController::class, 'download'])->middleware('permission:documents.view|documents.manage')->name('download');
        Route::get('/{document}/history', [DocumentController::class, 'history'])->middleware('permission:documents.view|documents.manage')->name('history');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->middleware('permission:documents.delete|documents.manage')->name('destroy');
    });

    Route::prefix('daily-reports')->name('daily-reports.')->group(function () {
        Route::get('/', [DailyReportController::class, 'index'])->middleware('permission:daily_reports.view|daily_reports.manage')->name('index');
        Route::get('/create', [DailyReportController::class, 'create'])->middleware('permission:daily_reports.create|daily_reports.manage')->name('create');
        Route::post('/', [DailyReportController::class, 'store'])->middleware('permission:daily_reports.create|daily_reports.manage')->name('store');
        Route::get('/export', [DailyReportController::class, 'export'])->middleware('permission:reports.export|daily_reports.manage')->name('export');
        Route::get('/{dailyReport}', [DailyReportController::class, 'show'])->middleware('permission:daily_reports.view|daily_reports.manage')->name('show');
        Route::get('/{dailyReport}/edit', [DailyReportController::class, 'edit'])->middleware('permission:daily_reports.update|daily_reports.manage')->name('edit');
        Route::put('/{dailyReport}', [DailyReportController::class, 'update'])->middleware('permission:daily_reports.update|daily_reports.manage')->name('update');
        Route::delete('/{dailyReport}', [DailyReportController::class, 'destroy'])->middleware('permission:daily_reports.delete|daily_reports.manage')->name('destroy');
        Route::get('/{dailyReport}/photograph', [DailyReportController::class, 'photograph'])->middleware('permission:daily_reports.view|daily_reports.manage')->name('photograph');
        Route::get('/{dailyReport}/documents/{document}', [DailyReportController::class, 'downloadDocument'])->middleware('permission:daily_reports.view|daily_reports.manage')->scopeBindings()->name('documents.download');
        Route::delete('/{dailyReport}/documents/{document}', [DailyReportController::class, 'destroyDocument'])->middleware('permission:daily_reports.update|daily_reports.manage')->scopeBindings()->name('documents.destroy');
    });

    Route::prefix('projects')->name('projects.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->middleware('permission:projects.view')->name('index');
        Route::get('/create/new', [ProjectController::class, 'create'])->middleware('permission:projects.create|projects.manage')->name('create');
        Route::post('/', [ProjectController::class, 'store'])->middleware('permission:projects.create|projects.manage')->name('store');
        Route::get('/{project}/manage', [ProjectController::class, 'show'])->middleware('permission:projects.view')->name('show');
        Route::get('/{project}/manage/cover', [ProjectController::class, 'cover'])->middleware('permission:projects.view')->name('cover');
        Route::get('/{project}/edit', [ProjectController::class, 'edit'])->middleware('permission:projects.update|projects.manage')->name('edit');
        Route::put('/{project}', [ProjectController::class, 'update'])->middleware('permission:projects.update|projects.manage')->name('update');
        Route::delete('/{project}', [ProjectController::class, 'destroy'])->middleware('permission:projects.delete|projects.manage')->name('destroy');
        Route::post('/{project}/documents', [ProjectDocumentController::class, 'store'])->middleware('permission:documents.upload|documents.manage')->name('documents.store');
        Route::get('/{project}/documents/{document}', [ProjectDocumentController::class, 'download'])->middleware('permission:documents.view|documents.manage')->name('documents.download');
        Route::delete('/{project}/documents/{document}', [ProjectDocumentController::class, 'destroy'])->middleware('permission:documents.delete|documents.manage')->name('documents.destroy');

        Route::prefix('{project}/milestones')->name('milestones.')->scopeBindings()->group(function () {
            Route::get('/create', [MilestoneController::class, 'create'])->middleware('permission:milestones.create|milestones.manage')->name('create');
            Route::post('/', [MilestoneController::class, 'store'])->middleware('permission:milestones.create|milestones.manage')->name('store');
            Route::get('/{milestone}', [MilestoneController::class, 'show'])->middleware('permission:milestones.view')->name('show');
            Route::get('/{milestone}/deadline-extension', [DeadlineExtensionController::class, 'create'])->middleware('permission:deadline_extensions.request')->name('deadline-extension.create');
            Route::post('/{milestone}/deadline-extension', [DeadlineExtensionController::class, 'store'])->middleware('permission:deadline_extensions.request')->name('deadline-extension.store');
            Route::get('/{milestone}/edit', [MilestoneController::class, 'edit'])->middleware('permission:milestones.update|milestones.manage')->name('edit');
            Route::put('/{milestone}', [MilestoneController::class, 'update'])->middleware('permission:milestones.update|milestones.manage')->name('update');
            Route::delete('/{milestone}', [MilestoneController::class, 'destroy'])->middleware('permission:milestones.delete|milestones.manage')->name('destroy');
            Route::post('/{milestone}/documents', [MilestoneController::class, 'storeDocument'])->middleware('permission:documents.upload|documents.manage')->name('documents.store');
            Route::get('/{milestone}/documents/{document}', [MilestoneController::class, 'downloadDocument'])->middleware('permission:documents.view|documents.manage')->name('documents.download');
            Route::delete('/{milestone}/documents/{document}', [MilestoneController::class, 'destroyDocument'])->middleware('permission:documents.delete|documents.manage')->name('documents.destroy');

            Route::prefix('{milestone}/updates')->name('updates.')->scopeBindings()->group(function () {
                Route::get('/create', [UpdateController::class, 'create'])->middleware('permission:updates.create')->name('create');
                Route::post('/', [UpdateController::class, 'store'])->middleware('permission:updates.create')->name('store');
                Route::get('/{update}', [UpdateController::class, 'show'])->middleware('permission:updates.view')->name('show');
                Route::get('/{update}/edit', [UpdateController::class, 'edit'])->middleware('permission:updates.update')->name('edit');
                Route::put('/{update}', [UpdateController::class, 'update'])->middleware('permission:updates.update')->name('update');
                Route::post('/{update}/submit', [UpdateController::class, 'submit'])->middleware('permission:updates.submit')->name('submit');
                Route::post('/{update}/advance', [UpdateController::class, 'advance'])->middleware('permission:updates.review|updates.complete')->name('advance');
                Route::post('/{update}/cancel', [UpdateController::class, 'cancel'])->middleware('permission:updates.review|updates.delete')->name('cancel');
                Route::post('/{update}/reopen', [UpdateController::class, 'reopen'])->middleware('permission:updates.review')->name('reopen');
                Route::delete('/{update}', [UpdateController::class, 'destroy'])->middleware('permission:updates.delete')->name('destroy');
            });
        });
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view|users.manage')->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:users.create|users.manage')->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create|users.manage')->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:users.view|users.manage')->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:users.update|users.manage')->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.update|users.manage')->name('users.update');
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->middleware('permission:users.update|users.manage')->name('users.status');
        Route::post('/users/{user}/password-reset', [UserController::class, 'sendPasswordReset'])->middleware('permission:users.reset_password|users.manage')->name('users.password-reset');
        Route::post('/users/{user}/revoke-sessions', [UserController::class, 'revokeSessions'])->middleware('permission:users.reset_password|users.manage')->name('users.revoke-sessions');
        Route::post('/users/{user}/photo', [UserController::class, 'updatePhoto'])->middleware('permission:users.update|users.manage')->name('users.photo');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete|users.manage')->name('users.destroy');

        Route::get('/departments', [DepartmentController::class, 'index'])->middleware('permission:departments.view|departments.manage')->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])->middleware('permission:departments.manage')->name('departments.store');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])->middleware('permission:departments.manage')->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->middleware('permission:departments.manage')->name('departments.destroy');
    });
});
