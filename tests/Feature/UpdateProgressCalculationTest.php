<?php
namespace Tests\Feature;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Update;
use App\Models\User;
use App\Services\ProgressCalculationService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class UpdateProgressCalculationTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp():void { parent::setUp();$this->seed(RolePermissionSeeder::class); }
    private function fixture():array
    {
        $manager=User::factory()->create();$manager->assignRole('project-manager');
        $project=Project::create(['code'=>'BNI-PRJ-'.strtoupper(bin2hex(random_bytes(3))),'reference_number'=>'BNI/PRJ/'.strtoupper(bin2hex(random_bytes(4))),'name'=>'Progress Project','status'=>'active','project_manager_id'=>$manager->id,'created_by'=>$manager->id]);
        $milestone=$project->milestones()->create(['code'=>'BNI-MST-'.strtoupper(bin2hex(random_bytes(3))),'name'=>'Progress Milestone','status'=>'in_progress','created_by'=>$manager->id]);
        return [$manager,$project,$milestone];
    }
    private function addUpdate(Milestone $milestone,User $user,string $status,string $ref):Update
    {
        $progress=config("projecttrack.update_statuses.{$status}.progress",0);
        return Update::create(['project_id'=>$milestone->project_id,'milestone_id'=>$milestone->id,'reference_number'=>$ref,'title'=>$ref,'status'=>$status,'progress_percentage'=>$progress,'created_by'=>$user->id]);
    }
    public function test_all_five_configured_statuses_have_the_required_progress_values():void
    {
        $this->assertSame(0,config('projecttrack.update_statuses.draft.progress'));
        $this->assertSame(25,config('projecttrack.update_statuses.submitted.progress'));
        $this->assertSame(50,config('projecttrack.update_statuses.processing.progress'));
        $this->assertSame(75,config('projecttrack.update_statuses.achieved.progress'));
        $this->assertSame(100,config('projecttrack.update_statuses.completed.progress'));
    }
    public function test_status_progress_mapping_is_exact_and_uses_two_decimal_precision():void
    {
        [$user,$project,$milestone]=$this->fixture();$service=app(ProgressCalculationService::class);
        $this->assertSame(0.0,$service->milestoneProgress($milestone));
        $this->addUpdate($milestone,$user,'submitted','BNI-UPD-MAP001');
        $this->addUpdate($milestone,$user,'processing','BNI-UPD-MAP002');
        $this->assertSame(37.5,$service->milestoneProgress($milestone));
        $this->assertSame('37.50',$milestone->fresh()->progress_percentage);
    }
    public function test_cancelled_updates_are_excluded_from_milestone_and_project_averages():void
    {
        [$user,$project,$milestone]=$this->fixture();$service=app(ProgressCalculationService::class);
        $this->addUpdate($milestone,$user,'submitted','BNI-UPD-CAN001');
        $cancelled=$this->addUpdate($milestone,$user,'completed','BNI-UPD-CAN002');
        $cancelled->cancel('Duplicate record');
        $this->assertSame(25.0,$service->milestoneProgress($milestone));
        $this->assertSame(25.0,$service->projectProgress($project));
        $this->assertSame('25.00',$project->fresh()->progress_percentage);
    }
    public function test_project_progress_is_unweighted_average_of_active_milestones():void
    {
        [$user,$project,$first]=$this->fixture();$second=$project->milestones()->create(['code'=>'BNI-MST-SECOND','name'=>'Second','status'=>'in_progress']);
        $this->addUpdate($first,$user,'completed','BNI-UPD-PRJ001');
        $this->addUpdate($second,$user,'submitted','BNI-UPD-PRJ002');
        $this->assertSame(62.5,app(ProgressCalculationService::class)->projectProgress($project));
    }
    public function test_update_workflow_records_history_and_recalculates_progress():void
    {
        [$manager,$project,$milestone]=$this->fixture();$manager->givePermissionTo('updates.view','updates.create','updates.update','updates.submit','updates.review');
        $response=$this->actingAs($manager)->post(route('projects.milestones.updates.store',[$project,$milestone]),['title'=>'Weekly delivery','details'=>'Completed analysis','responsible_user_id'=>$manager->id]);
        $update=Update::firstOrFail();$response->assertRedirect(route('projects.milestones.updates.show',[$project,$milestone,$update]));
        $this->actingAs($manager)->post(route('projects.milestones.updates.submit',[$project,$milestone,$update]))->assertRedirect();
        $this->assertSame('submitted',$update->fresh()->status);$this->assertSame('25.00',$milestone->fresh()->progress_percentage);
        $this->assertDatabaseHas('update_status_histories',['update_id'=>$update->id,'to_status'=>'submitted']);
        $this->actingAs($manager)->post(route('projects.milestones.updates.advance',[$project,$milestone,$update]),['remarks'=>'Work started'])->assertRedirect();
        $this->assertSame('processing',$update->fresh()->status);
        $this->actingAs($manager)->post(route('projects.milestones.updates.advance',[$project,$milestone,$update]),['remarks'=>'Deliverable achieved'])->assertRedirect();
        $this->assertSame('achieved',$update->fresh()->status);
        $this->actingAs($manager)->post(route('projects.milestones.updates.advance',[$project,$milestone,$update]),['remarks'=>'Verified complete'])->assertRedirect();
        $this->assertSame('completed',$update->fresh()->status);
        $this->assertSame('100.00',$project->fresh()->progress_percentage);
    }
    public function test_cancelled_update_is_excluded_and_completed_update_can_be_reopened_by_reviewer():void
    {
        [$manager,$project,$milestone]=$this->fixture();$manager->givePermissionTo('updates.view','updates.create','updates.update','updates.submit','updates.review','updates.delete');
        $update=$this->addUpdate($milestone,$manager,'completed','BNI-UPD-REOPEN1');
        $this->actingAs($manager)->post(route('projects.milestones.updates.reopen',[$project,$milestone,$update]),['remarks'=>'Further work required'])->assertRedirect();
        $this->assertSame('processing',$update->fresh()->status);$this->assertSame('50.00',$milestone->fresh()->progress_percentage);
        $this->actingAs($manager)->post(route('projects.milestones.updates.cancel',[$project,$milestone,$update]),['cancellation_reason'=>'Withdrawn'])->assertRedirect();
        $this->assertSame(0.0,app(ProgressCalculationService::class)->milestoneProgress($milestone));
        $this->actingAs($manager)->post(route('projects.milestones.updates.reopen',[$project,$milestone,$update]),['remarks'=>'Work resumed'])->assertRedirect();
        $this->assertSame('processing',$update->fresh()->status);
        $this->assertSame('50.00',$milestone->fresh()->progress_percentage);
    }
}
