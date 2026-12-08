<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProjectProgressController;
use App\Http\Controllers\Admin\ProjectActivityController;
use App\Http\Controllers\Admin\ProjectUpdateController;
use App\Http\Controllers\Admin\ProjectMilestoneController;
use App\Http\Controllers\Admin\ProjectMilestoneUpdateController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ProjectReportController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'active.account',
])->group(function () {
    Route::get('/dashboard', DashboardController::class)->middleware('project.permission')->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('project.permission')->group(function () {
        Route::resource('users', UserManagementController::class)->except(['show', 'destroy']);
        Route::resource('projects', ProjectController::class);
        Route::post('projects/{project}/rotate-report-link', [ProjectController::class, 'rotateReportLink'])
            ->name('projects.rotate-report-link');

        Route::get('projects/{project}/categories', [ProjectProgressController::class, 'index'])->name('projects.categories.index');
        Route::get('projects/{project}/categories/create', [ProjectProgressController::class, 'create'])->name('projects.categories.create');
        Route::post('projects/{project}/categories', [ProjectProgressController::class, 'store'])->name('projects.categories.store');
        Route::get('projects/{project}/categories/{category}/edit', [ProjectProgressController::class, 'edit'])->whereNumber('category')->name('projects.categories.edit');
        Route::put('projects/{project}/categories/{category}', [ProjectProgressController::class, 'update'])->whereNumber('category')->name('projects.categories.update');
        Route::delete('projects/{project}/categories/{category}', [ProjectProgressController::class, 'destroy'])->whereNumber('category')->name('projects.categories.destroy');
        Route::put('projects/{project}/categories-allocation', [ProjectProgressController::class, 'updateAllocation'])->name('projects.categories.allocation');

        Route::get('projects/{project}/categories/{category}/activities', [ProjectActivityController::class, 'index'])->whereNumber('category')->name('projects.categories.activities.index');
        Route::get('projects/{project}/categories/{category}/activities/create', [ProjectActivityController::class, 'create'])->whereNumber('category')->name('projects.categories.activities.create');
        Route::post('projects/{project}/categories/{category}/activities', [ProjectActivityController::class, 'store'])->whereNumber('category')->name('projects.categories.activities.store');
        Route::get('projects/{project}/categories/{category}/activities/{activity}/edit', [ProjectActivityController::class, 'edit'])->whereNumber('category')->whereNumber('activity')->name('projects.categories.activities.edit');
        Route::put('projects/{project}/categories/{category}/activities/{activity}', [ProjectActivityController::class, 'update'])->whereNumber('category')->whereNumber('activity')->name('projects.categories.activities.update');
        Route::delete('projects/{project}/categories/{category}/activities/{activity}', [ProjectActivityController::class, 'destroy'])->whereNumber('category')->whereNumber('activity')->name('projects.categories.activities.destroy');
        Route::put('projects/{project}/categories/{category}/activities-allocation', [ProjectActivityController::class, 'updateAllocation'])->whereNumber('category')->name('projects.categories.activities.allocation');

        Route::get('projects/{project}/updates', [ProjectUpdateController::class, 'index'])->name('projects.updates.index');
        Route::get('projects/{project}/updates/create', [ProjectUpdateController::class, 'create'])->name('projects.updates.create');
        Route::post('projects/{project}/updates', [ProjectUpdateController::class, 'store'])->name('projects.updates.store');
        Route::get('projects/{project}/updates/{update}/edit', [ProjectUpdateController::class, 'edit'])->name('projects.updates.edit');
        Route::put('projects/{project}/updates/{update}', [ProjectUpdateController::class, 'update'])->name('projects.updates.update');
        Route::delete('projects/{project}/updates/{update}', [ProjectUpdateController::class, 'destroy'])->name('projects.updates.destroy');
        Route::post('projects/{project}/updates/{update}/submit', [ProjectUpdateController::class, 'submit'])->name('projects.updates.submit');
        Route::post('projects/{project}/updates/{update}/publish', [ProjectUpdateController::class, 'publish'])->name('projects.updates.publish');
        Route::post('projects/{project}/updates/{update}/notification/retry', [ProjectUpdateController::class, 'retryNotification'])->name('projects.updates.notification.retry');
        Route::post('projects/{project}/updates/{update}/reject', [ProjectUpdateController::class, 'reject'])->name('projects.updates.reject');
        Route::get('projects/{project}/updates/{update}/attachments/{attachment}', [ProjectUpdateController::class, 'downloadAttachment'])->whereNumber('attachment')->name('projects.updates.attachments.download');
        Route::get('projects/{project}/progress-history', [ProjectUpdateController::class, 'history'])->name('projects.progress-history');

        Route::resource('projects.milestones', ProjectMilestoneController::class)->parameters(['milestones' => 'milestone']);
        Route::get('projects/{project}/milestones/{milestone}/updates', [ProjectMilestoneUpdateController::class, 'index'])->name('projects.milestones.updates.index');
        Route::get('projects/{project}/milestones/{milestone}/updates/create', [ProjectMilestoneUpdateController::class, 'create'])->name('projects.milestones.updates.create');
        Route::post('projects/{project}/milestones/{milestone}/updates', [ProjectMilestoneUpdateController::class, 'store'])->name('projects.milestones.updates.store');
        Route::get('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/edit', [ProjectMilestoneUpdateController::class, 'edit'])->name('projects.milestones.updates.edit');
        Route::put('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}', [ProjectMilestoneUpdateController::class, 'update'])->name('projects.milestones.updates.update');
        Route::delete('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}', [ProjectMilestoneUpdateController::class, 'destroy'])->name('projects.milestones.updates.destroy');
        Route::post('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/submit', [ProjectMilestoneUpdateController::class, 'submit'])->name('projects.milestones.updates.submit');
        Route::post('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/approve', [ProjectMilestoneUpdateController::class, 'approve'])->name('projects.milestones.updates.approve');
        Route::post('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/reject', [ProjectMilestoneUpdateController::class, 'reject'])->name('projects.milestones.updates.reject');
        Route::post('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/notifications/{notification}/retry', [ProjectMilestoneUpdateController::class, 'retryNotification'])->name('projects.milestones.updates.notification.retry');
        Route::get('projects/{project}/milestones/{milestone}/updates/{milestoneUpdate}/attachments/{attachment}', [ProjectMilestoneUpdateController::class, 'download'])->whereNumber('attachment')->name('projects.milestones.updates.attachments.download');

    });
});

// Director reporting portal: public slug mode or bearer-token mode is selected globally.
Route::prefix('project-report')->name('reports.')->group(function () {
    Route::get('{identifier}', [ProjectReportController::class, 'showBySlug'])->name('show');
    Route::get('{identifier}/updates', [ProjectReportController::class, 'archiveBySlug'])->name('archive');
    Route::get('{identifier}/updates/{update}', [ProjectReportController::class, 'updateBySlug'])->whereNumber('update')->name('update');
    Route::get('{identifier}/attachments/{attachment}', [ProjectReportController::class, 'attachmentBySlug'])->whereNumber('attachment')->name('attachment');
});
