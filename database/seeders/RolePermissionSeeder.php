<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * The canonical permission registry for the BNI PLC ProjectTrack modules.
     * Names use module.action so they can be applied consistently in routes,
     * policies, Blade directives, and future administration screens.
     *
     * @var array<string, string>
     */
    public const PERMISSIONS = [
        'dashboard.view' => 'View the administrative dashboard',

        'projects.view' => 'View projects',
        'projects.create' => 'Create projects',
        'projects.update' => 'Update projects',
        'projects.delete' => 'Delete projects',
        'projects.assign' => 'Assign project owners and teams',
        'projects.manage' => 'Fully manage project settings',

        'milestones.view' => 'View project milestones',
        'milestones.create' => 'Create milestones',
        'milestones.update' => 'Update milestones',
        'milestones.delete' => 'Delete milestones',
        'milestones.manage' => 'Fully manage milestones',
        'milestones.assign' => 'Assign milestone responsible persons',

        'updates.view' => 'View project updates',
        'updates.create' => 'Create project updates',
        'updates.update' => 'Update project updates',
        'updates.delete' => 'Delete project updates',
        'updates.submit' => 'Submit project updates for review',
        'updates.review' => 'Review and process project updates',
        'updates.complete' => 'Mark project updates completed',
        'updates.assign' => 'Assign update responsibility to employees',

        'daily_reports.view' => 'View daily reports',
        'daily_reports.create' => 'Create daily reports',
        'daily_reports.update' => 'Update daily reports',
        'daily_reports.delete' => 'Delete daily reports',
        'daily_reports.manage' => 'Manage daily reports',

        'documents.view' => 'View project documents',
        'documents.upload' => 'Upload project documents',
        'documents.update' => 'Update project documents',
        'documents.delete' => 'Delete project documents',
        'documents.manage' => 'Manage project documents',
        'documents.search' => 'Search the central document register',
        'documents.preview' => 'Preview supported documents',
        'documents.versions' => 'Manage document versions',

        'director_feedback.view' => 'View director feedback',
        'director_feedback.create' => 'Create director feedback',
        'director_feedback.respond' => 'Respond to director feedback',
        'director_feedback.resolve' => 'Resolve director feedback threads',
        'director_feedback.manage' => 'Manage director feedback',

        'deadline_extensions.view' => 'View deadline extension requests',
        'deadline_extensions.request' => 'Request a deadline extension',
        'deadline_extensions.review' => 'Approve or reject deadline extensions',
        'notifications.manage' => 'Configure notification events, recipients and delivery logs',

        'users.view' => 'View users and employee accounts',
        'users.create' => 'Create user accounts',
        'users.update' => 'Update user accounts',
        'users.delete' => 'Deactivate or delete user accounts',
        'users.assign_roles' => 'Assign roles to users',
        'users.manage' => 'Fully manage user accounts',
        'users.reset_password' => 'Send administrative password reset links',
        'users.activate' => 'Activate employee accounts',
        'users.deactivate' => 'Deactivate employee accounts',
        'departments.view' => 'View departments',
        'departments.manage' => 'Create and manage departments',

        'roles.view' => 'View roles and permissions',
        'roles.create' => 'Create roles',
        'roles.update' => 'Update roles and permission assignments',
        'roles.delete' => 'Delete roles',
        'permissions.assign_direct' => 'Grant direct permissions to users',

        'reports.view' => 'View reports and analytics',
        'reports.export' => 'Export reports',
        'audit_logs.view' => 'View audit logs',
        'audit_logs.export' => 'Export audit logs',
        'templates.view' => 'View project templates',
        'templates.manage' => 'Create and manage project templates',
        'settings.view' => 'View system settings',
        'settings.manage' => 'Manage system settings',
        'backups.manage' => 'Create and download protected system backups',
    ];

    /**
     * @var array<string, array<int, string>>
     */
    public const ROLE_PERMISSIONS = [
        'super-admin' => ['*'],
        'system-admin' => ['*'],
        'director' => [
            'dashboard.view',
            'projects.view',
            'milestones.view',
            'updates.view',
            'updates.review',
            'updates.complete',
            'departments.view',
            'daily_reports.view',
            'documents.view',
            'documents.preview',
            'documents.search',
            'director_feedback.view',
            'director_feedback.create',
            'director_feedback.manage',
            'director_feedback.resolve',
            'deadline_extensions.view',
            'deadline_extensions.review',
            'notifications.manage',
            'reports.view',
            'reports.export',
            'audit_logs.view',
        ],
        'department-head' => [
            'dashboard.view',
            'projects.view',
            'milestones.view',
            'updates.view',
            'departments.view',
            'updates.review',
            'daily_reports.view',
            'daily_reports.manage',
            'documents.view',
            'documents.upload',
            'documents.manage',
            'documents.search',
            'documents.preview',
            'documents.versions',
            'director_feedback.view',
            'director_feedback.respond',
            'director_feedback.resolve',
            'deadline_extensions.view',
            'deadline_extensions.request',
            'reports.view',
        ],
        'project-manager' => [
            'dashboard.view',
            'projects.view',
            'projects.create',
            'projects.update',
            'projects.assign',
            'milestones.view',
            'milestones.create',
            'milestones.update',
            'milestones.manage',
            'milestones.assign',
            'updates.view',
            'updates.create',
            'updates.update',
            'updates.submit',
            'updates.review',
            'updates.complete',
            'updates.assign',
            'daily_reports.view',
            'daily_reports.create',
            'daily_reports.update',
            'daily_reports.manage',
            'documents.view',
            'documents.upload',
            'documents.update',
            'documents.search',
            'documents.preview',
            'documents.versions',
            'documents.manage',
            'director_feedback.view',
            'director_feedback.respond',
            'deadline_extensions.view',
            'deadline_extensions.request',
            'reports.view',
            'reports.export',
            'templates.view',
        ],
        'project-coordinator' => [
            'dashboard.view',
            'projects.view',
            'milestones.view',
            'updates.view',
            'updates.create',
            'updates.update',
            'updates.submit',
            'daily_reports.view',
            'daily_reports.create',
            'daily_reports.update',
            'documents.view',
            'documents.upload',
            'documents.search',
            'documents.preview',
            'director_feedback.view',
            'director_feedback.respond',
            'deadline_extensions.view',
            'deadline_extensions.request',
            'reports.view',
            'templates.view',
        ],
        'employee' => [
            'dashboard.view',
            'projects.view',
            'milestones.view',
            'updates.view',
            'updates.create',
            'updates.update',
            'updates.submit',
            'daily_reports.view',
            'daily_reports.create',
            'documents.view',
            'documents.upload',
            'director_feedback.view',
            'director_feedback.respond',
            'director_feedback.resolve',
            'deadline_extensions.view',
            'deadline_extensions.request',
        ],
    ];

    /** @var array<string, string> */
    public const ROLE_LABELS = [
        'super-admin' => 'Super Administrator',
        'system-admin' => 'System Administrator',
        'director' => 'Director',
        'department-head' => 'Department Head',
        'project-manager' => 'Project Manager',
        'project-coordinator' => 'Project Coordinator',
        'employee' => 'Employee',
    ];

    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach (array_keys(self::PERMISSIONS) as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        foreach (self::ROLE_LABELS as $roleName => $label) {
            $role = Role::findOrCreate($roleName, 'web');
            $permissionNames = self::ROLE_PERMISSIONS[$roleName];

            $role->syncPermissions(
                $permissionNames === ['*']
                    ? Permission::query()->where('guard_name', 'web')->get()
                    : $permissionNames
            );
        }

        $registrar->forgetCachedPermissions();
        $this->command?->info('BNI ProjectTrack roles and permissions have been seeded.');
    }
}
