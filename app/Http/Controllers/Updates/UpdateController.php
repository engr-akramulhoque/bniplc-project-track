<?php
namespace App\Http\Controllers\Updates;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\Update;
use App\Models\User;
use App\Services\ProgressCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __construct(private ProgressCalculationService $progress) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Update::class);
        $user=$request->user();
        $query=Update::with(['project','milestone','responsible'])->whereHas('project',function($q)use($user){
            if(!$user->hasAnyRole(['super-admin','system-admin','director'])&&!$user->can('projects.manage')){
                $q->where(function($v)use($user){$v->where('project_manager_id',$user->id)->orWhere('created_by',$user->id)->orWhereHas('teamMembers',fn($t)=>$t->where('users.id',$user->id))->orWhereHas('milestones',fn($m)=>$m->where('responsible_user_id',$user->id)->orWhereHas('updates',fn($u)=>$u->where('responsible_user_id',$user->id)->orWhere('created_by',$user->id)));if($user->hasRole('department-head')&&$user->department_id)$v->orWhere('department_id',$user->department_id);});
            }
        });
        $query->when($request->filled('q'),fn($q)=>$q->where(fn($s)=>$s->where('title','like','%'.$request->q.'%')->orWhere('reference_number','like','%'.$request->q.'%')))
            ->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))
            ->when($request->filled('project_id'),fn($q)=>$q->where('project_id',$request->integer('project_id')));
        return view('updates.index',['updates'=>$query->latest()->paginate(15)->withQueryString(),'statuses'=>array_merge(collect(config('projecttrack.update_statuses'))->mapWithKeys(fn($row,$key)=>[$key=>$row['label']])->all(), ['cancelled'=>'Cancelled'])]);
    }

    public function create(Project $project, Milestone $milestone): View
    {
        abort_unless($milestone->project_id===$project->id,404);$this->authorize('create',[Update::class,$milestone]);
        return view('updates.create',['project'=>$project,'milestone'=>$milestone,'employees'=>User::where('is_active',true)->orderBy('name')->get(['id','name','employee_id','designation'])]);
    }

    public function store(Request $request, Project $project, Milestone $milestone): RedirectResponse
    {
        abort_unless($milestone->project_id===$project->id,404);$this->authorize('create',[Update::class,$milestone]);
        $data=$request->validate(['title'=>['required','string','max:255'],'details'=>['nullable','string','max:30000'],'report_date'=>['nullable','date'],'responsible_user_id'=>['nullable','integer',Rule::exists('users','id')->where('is_active',true)]]);
        abort_unless(empty($data['responsible_user_id']) || (int)$data['responsible_user_id']===(int)$request->user()->id || $request->user()->can('updates.assign'),403,'You are not allowed to assign updates to other employees.');
        $data['project_id']=$project->id;$data['milestone_id']=$milestone->id;$data['reference_number']=$this->reference();$data['created_by']=$request->user()->id;$data['status']='draft';$data['progress_percentage']='0.00';
        $update=DB::transaction(function()use($data,$milestone){$u=Update::create($data);$u->histories()->create(['user_id'=>auth()->id(),'from_status'=>null,'to_status'=>'draft','from_percentage'=>'0.00','to_percentage'=>'0.00','remarks'=>'Update created']);$milestone->logActivity('update_created',"Update {$u->reference_number} created.",['update_id'=>$u->id]);$this->progress->recalculateForMilestone($milestone);return $u;});
        return redirect()->route('projects.milestones.updates.show',[$project,$milestone,$update])->with('status','Update created successfully.');
    }

    public function show(Project $project, Milestone $milestone, Update $update): View
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('view',$update);$update->load(['project','milestone','responsible','creator','histories.user']);
        return view('updates.show',compact('project','milestone','update'));
    }

    public function edit(Project $project, Milestone $milestone, Update $update): View
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('update',$update);
        return view('updates.edit',['project'=>$project,'milestone'=>$milestone,'update'=>$update,'employees'=>User::where('is_active',true)->orderBy('name')->get(['id','name','employee_id','designation'])]);
    }

    public function update(Request $request, Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('update',$update);
        if(!$update->isEditable()&&!$request->user()->can('updates.review'))abort(403,'Only draft updates can be edited by their owner.');
        $data=$request->validate(['title'=>['required','string','max:255'],'details'=>['nullable','string','max:30000'],'report_date'=>['nullable','date'],'responsible_user_id'=>['nullable','integer',Rule::exists('users','id')->where('is_active',true)]]);
        abort_unless(empty($data['responsible_user_id']) || (int)$data['responsible_user_id']===(int)$request->user()->id || $request->user()->can('updates.assign') || (int)$data['responsible_user_id']===(int)$update->responsible_user_id,403,'You are not allowed to reassign this update.');
        DB::transaction(function()use($update,$data,$milestone){
            $before=$update->only(array_keys($data));$update->update($data);
            $update->histories()->create(['user_id'=>auth()->id(),'from_status'=>$update->status,'to_status'=>$update->status,'from_percentage'=>$update->progress_percentage,'to_percentage'=>$update->progress_percentage,'remarks'=>'Update details edited']);
            $milestone->logActivity('update_edited',"Update {$update->reference_number} edited.",['update_id'=>$update->id,'before'=>$before,'after'=>$data]);
        });
        return redirect()->route('projects.milestones.updates.show',[$project,$milestone,$update])->with('status','Update saved.');
    }

    public function submit(Request $request, Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('submit',$update);
        DB::transaction(function()use($update,$milestone,$request){$update->recordStatus('submitted',$request->input('remarks'));$this->progress->recalculateForMilestone($milestone);});
        $update->loadMissing(['project','responsible','creator']);
        $reviewers=User::query()->where('is_active',true)->get()->filter(fn($u)=>$u->can('updates.review'));
        app(\App\Services\NotificationRouter::class)->send($reviewers->merge(collect([$update->responsible,$update->creator])) ,new \App\Notifications\UpdateWorkflowNotification($update,'submitted'),'updates',$project);
        return back()->with('status','Update submitted for review.');
    }

    public function advance(Request $request, Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);
        $next=['submitted'=>'processing','processing'=>'achieved','achieved'=>'completed'];$to=$next[$update->status]??null;abort_unless($to,422,'This update has no next review status.');
        $this->authorize($to==='completed'?'complete':'review',$update);
        if ($to === 'completed' && config('projecttrack.workflow.require_director_completion', false)) {
            abort_unless($request->user()->hasAnyRole(['director', 'system-admin', 'super-admin']), 403, 'System configuration requires a director to approve update completion.');
        }
        $data=$request->validate(['remarks'=>['nullable','string','max:5000']]);
        DB::transaction(function()use($update,$milestone,$to,$data){$update->recordStatus($to,$data['remarks']??null);$this->progress->recalculateForMilestone($milestone);});
        $update->loadMissing(['project','responsible','creator']);
        app(\App\Services\NotificationRouter::class)->send(collect([$update->responsible,$update->creator,$project->manager]),new \App\Notifications\UpdateWorkflowNotification($update,$to==='completed'?'completed':'reviewed'),'updates',$project);
        return back()->with('status','Update status advanced to '.ucfirst($to).'.');
    }

    public function cancel(Request $request, Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('cancel',$update);
        $data=$request->validate(['cancellation_reason'=>[config('projecttrack.workflow.require_cancellation_reason', true) ? 'required' : 'nullable','string','max:5000']]);
        DB::transaction(function()use($update,$milestone,$data){$update->cancel($data['cancellation_reason']);$this->progress->recalculateForMilestone($milestone);});
        return back()->with('status','Update cancelled and excluded from progress calculations.');
    }

    public function reopen(Request $request, Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);abort_unless(config('projecttrack.workflow.allow_reopen', true),403,'Update reopening is disabled by system configuration.');$this->authorize('reopen',$update);
        $data=$request->validate(['remarks'=>['required','string','max:5000']]);
        DB::transaction(function()use($update,$milestone,$data){$update->forceFill(['cancelled_at'=>null,'cancellation_reason'=>null])->save();$update->recordStatus('processing',$data['remarks']);$this->progress->recalculateForMilestone($milestone);});
        return back()->with('status','Update reopened for processing.');
    }

    public function destroy(Project $project, Milestone $milestone, Update $update): RedirectResponse
    {
        $this->assertParent($project,$milestone,$update);$this->authorize('delete',$update);$update->delete();$this->progress->recalculateForMilestone($milestone);
        return redirect()->route('projects.milestones.show',[$project,$milestone])->with('status','Update archived.');
    }

    private function assertParent(Project $project,Milestone $milestone,Update $update): void { abort_unless($milestone->project_id===$project->id&&$update->project_id===$project->id&&$update->milestone_id===$milestone->id,404); }
    private function reference(): string { do{$ref='BNI-UPD-'.now()->format('Y').'-'.Str::upper(Str::random(6));}while(Update::withTrashed()->where('reference_number',$ref)->exists());return $ref; }
}
