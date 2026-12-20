<?php

namespace App\Http\Controllers\Deadlines;

use App\Http\Controllers\Controller;
use App\Models\DeadlineExtensionRequest;
use App\Models\Milestone;
use App\Notifications\DeadlineExtensionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DeadlineExtensionController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can('deadline_extensions.view'), 403);
        $baseQuery = DeadlineExtensionRequest::query()->with(['milestone.project', 'requester', 'reviewer']);
        $this->scopeVisible($baseQuery, $request->user());
        $query = clone $baseQuery;
        $query->when($request->filled('status'), fn ($q) => $q->where('status', (string) $request->input('status')))
            ->when($request->filled('project_id'), fn ($q) => $q->whereHas('milestone', fn ($m) => $m->where('project_id', $request->integer('project_id'))));

        $milestones = Milestone::query()->with('project')->whereNotNull('current_approved_deadline')
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereDate('current_approved_deadline', '>=', today())
            ->whereDate('current_approved_deadline', '<=', today()->addDays(30));
        $this->scopeMilestones($milestones, $request->user());
        $upcoming = $milestones->orderBy('current_approved_deadline')->limit(12)->get();

        $overdueQuery = Milestone::query()->with('project')->overdue();
        $this->scopeMilestones($overdueQuery, $request->user());

        $counts = [
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
        ];
        $overdueCount = (clone $overdueQuery)->count();

        return view('deadlines.index', [
            'requests' => $query->latest()->paginate(15)->withQueryString(),
            'upcoming' => $upcoming,
            'overdue' => $overdueQuery->orderBy('current_approved_deadline')->limit(12)->get(),
            'overdueCount' => $overdueCount,
            'counts' => $counts,
        ]);
    }

    public function create(Request $request, Milestone $milestone): View
    {
        abort_unless($request->user()->can('deadline_extensions.request'), 403);
        $this->authorizeMilestone($request, $milestone);
        abort_if(in_array($milestone->status, ['completed', 'cancelled'], true), 422, 'Completed or cancelled milestones cannot request extensions.');
        abort_if(! $milestone->current_approved_deadline, 422, 'Set a current approved deadline before requesting an extension.');
        abort_if($milestone->deadlineExtensionRequests()->where('status', 'pending')->exists(), 422, 'A pending extension request already exists for this milestone.');
        return view('deadlines.create', compact('milestone'));
    }

    public function store(Request $request, Milestone $milestone): RedirectResponse
    {
        abort_unless($request->user()->can('deadline_extensions.request'), 403);
        $this->authorizeMilestone($request, $milestone);
        abort_if(in_array($milestone->status, ['completed', 'cancelled'], true), 422);
        abort_if(! $milestone->current_approved_deadline, 422);
        abort_if($milestone->deadlineExtensionRequests()->where('status', 'pending')->exists(), 422, 'A pending extension request already exists.');
        $data = $request->validate([
            'proposed_deadline' => ['required', 'date', 'after:'.$milestone->current_approved_deadline->toDateString()],
            'reason' => ['required', 'string', 'min:20', 'max:5000'],
        ]);
        $extension = DB::transaction(fn () => $milestone->deadlineExtensionRequests()->create([
            'requested_by' => $request->user()->id,
            'previous_deadline' => $milestone->current_approved_deadline,
            'proposed_deadline' => $data['proposed_deadline'],
            'reason' => $data['reason'], 'status' => 'pending',
        ]));
        $milestone->logActivity('extension_requested', 'Deadline extension requested.', [
            'extension_request_id' => $extension->id,
            'previous_deadline' => $extension->previous_deadline->toDateString(),
            'proposed_deadline' => $extension->proposed_deadline->toDateString(),
        ]);
        $reviewers = \App\Models\User::query()->where('is_active', true)->get()->filter(fn ($user) => $user->can('deadline_extensions.review'));
        app(\App\Services\NotificationRouter::class)->send($reviewers,new DeadlineExtensionNotification($extension,'submitted'),'extensions',$milestone->project);
        return redirect()->route('deadline-extensions.show', $extension)->with('status', 'Extension request submitted for approval.');
    }

    public function show(Request $request, DeadlineExtensionRequest $extension): View
    {
        abort_unless($request->user()->can('deadline_extensions.view'), 403);
        $extension->load(['milestone.project', 'requester', 'reviewer']);
        $this->authorizeMilestone($request, $extension->milestone);
        return view('deadlines.show', compact('extension'));
    }

    public function approve(Request $request, DeadlineExtensionRequest $extension): RedirectResponse
    {
        return $this->decide($request, $extension, 'approved');
    }

    public function reject(Request $request, DeadlineExtensionRequest $extension): RedirectResponse
    {
        return $this->decide($request, $extension, 'rejected');
    }

    private function decide(Request $request, DeadlineExtensionRequest $extension, string $decision): RedirectResponse
    {
        abort_unless($request->user()->can('deadline_extensions.review'), 403);
        $extension->load('milestone.project');
        $this->authorizeMilestone($request, $extension->milestone);
        $data = $request->validate(['reviewer_note' => [$decision === 'rejected' ? 'required' : 'nullable', 'string', 'max:3000']]);

        DB::transaction(function () use ($extension, $request, $decision, $data) {
            $locked = DeadlineExtensionRequest::query()->whereKey($extension->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'This extension request has already been reviewed.']);
            }
            $milestone = Milestone::query()->whereKey($locked->milestone_id)->lockForUpdate()->firstOrFail();
            if ($decision === 'approved') {
                if ($milestone->current_approved_deadline?->toDateString() !== $locked->previous_deadline->toDateString()) {
                    throw ValidationException::withMessages(['status' => 'The milestone deadline changed after this request was submitted. Please review the latest deadline and submit a new request.']);
                }
                $milestone->update(['current_approved_deadline' => $locked->proposed_deadline]);
            }
            $locked->update([
                'status' => $decision, 'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(), 'reviewer_note' => $data['reviewer_note'] ?? null,
            ]);
            $milestone->logActivity('extension_'.$decision, 'Deadline extension '.$decision.'.', [
                'extension_request_id' => $locked->id,
                'previous_deadline' => $locked->previous_deadline->toDateString(),
                'proposed_deadline' => $locked->proposed_deadline->toDateString(),
                'reviewed_by' => $request->user()->id,
            ]);
            $locked->load('milestone');
            app(\App\Services\NotificationRouter::class)->send(collect([$locked->requester,$milestone->responsible]),new DeadlineExtensionNotification($locked,$decision),'extensions',$milestone->project);
        });
        return back()->with('status', 'Extension request '.$decision.'.');
    }

    private function authorizeMilestone(Request $request, Milestone $milestone): void
    {
        abort_unless($milestone->project && \Illuminate\Support\Facades\Gate::forUser($request->user())->allows('view', $milestone->project), 403);
    }

    private function scopeVisible($query, $user): void
    {
        $query->whereHas('milestone', function ($m) use ($user) {
            $this->scopeMilestones($m, $user);
        });
    }

    private function scopeMilestones($query, $user): void
    {
        if ($user->hasAnyRole(['super-admin', 'system-admin', 'director']) || $user->can('projects.manage')) return;

        $query->where(function ($visible) use ($user) {
            $visible->where('responsible_user_id', $user->id)
                ->orWhereHas('project', function ($projects) use ($user) {
                    $projects->where(function ($access) use ($user) {
                        $access->where('project_manager_id', $user->id)
                            ->orWhere('created_by', $user->id)
                            ->orWhereHas('teamMembers', fn ($team) => $team->where('users.id', $user->id));
                        if ($user->hasRole('department-head') && $user->department_id) {
                            $access->orWhere('department_id', $user->department_id);
                        }
                    });
                });
        });
    }
}
