<?php

namespace App\Policies;

use App\Models\DailyReport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class DailyReportPolicy
{
    public function viewAny(User $user): bool { return $user->can('daily_reports.view') || $user->can('daily_reports.manage'); }
    public function view(User $user, DailyReport $report): bool { return ($user->can('daily_reports.view') || $user->can('daily_reports.manage')) && $report->project && Gate::forUser($user)->allows('view', $report->project); }
    public function create(User $user, Project $project): bool { return ($user->can('daily_reports.create') || $user->can('daily_reports.manage')) && Gate::forUser($user)->allows('view', $project); }
    public function update(User $user, DailyReport $report): bool { return ($user->can('daily_reports.update') || $user->can('daily_reports.manage')) && $this->view($user, $report) && ($user->can('daily_reports.manage') || $report->created_by === $user->id); }
    public function delete(User $user, DailyReport $report): bool { return ($user->can('daily_reports.delete') || $user->can('daily_reports.manage')) && $this->view($user, $report); }
}
