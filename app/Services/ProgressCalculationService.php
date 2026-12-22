<?php
namespace App\Services;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Update;
use Illuminate\Support\Facades\DB;
class ProgressCalculationService
{
    public function milestoneProgress(Milestone $milestone): float
    {
        $average=$milestone->updates()->active()->avg('progress_percentage');
        return $average===null?0.00:round((float)$average,2);
    }
    public function projectProgress(Project $project): float
    {
        $milestoneIds=$project->milestones()->where('status','!=','cancelled')->pluck('id');
        $count=$milestoneIds->count();
        if($count===0)return 0.00;
        $averages=Update::query()->active()->whereIn('milestone_id',$milestoneIds)
            ->selectRaw('milestone_id, AVG(progress_percentage) as average_progress')
            ->groupBy('milestone_id')->pluck('average_progress','milestone_id');
        $sum=0.0;
        foreach($milestoneIds as $id)$sum+=isset($averages[$id])?round((float)$averages[$id],2):0.00;
        return round($sum/$count,2);
    }
    public function recalculateMilestone(Milestone $milestone): float
    {
        $progress=$this->milestoneProgress($milestone); $milestone->forceFill(['progress_percentage'=>number_format($progress,2,'.','')])->saveQuietly(); return $progress;
    }
    public function recalculateProject(Project $project): float
    {
        $progress=$this->projectProgress($project); $project->forceFill(['progress_percentage'=>number_format($progress,2,'.','')])->saveQuietly(); return $progress;
    }
    public function recalculateForMilestone(Milestone $milestone): void
    {
        DB::transaction(function()use($milestone){$this->recalculateMilestone($milestone);if($milestone->project)$this->recalculateProject($milestone->project);});
    }
}
