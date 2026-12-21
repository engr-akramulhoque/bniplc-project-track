@extends('public-portal.layout')
@section('title', $project->name.' | BNI ProjectTrack')
@section('content')
<section class="detail-hero"><div class="wrap"><div class="crumb"><a href="{{ route('public.home') }}">Home</a> / Projects / {{ $project->name }}</div><div class="detail-hero-grid"><div><div class="eyebrow">{{ $project->code }} · {{ $project->department?->name ?? 'BNI PLC' }}</div><h1 class="page-title">{{ $project->name }}</h1><p class="detail-summary">{{ $project->description ?: 'Follow the progress, milestones and latest updates for this project.' }}</p><div class="detail-facts"><div>STATUS<strong>{{ str_replace('_',' ',$project->status) }}</strong></div><div>START DATE<strong>{{ $project->start_date?->format('d M Y') ?? '—' }}</strong></div><div>TARGET COMPLETION<strong>{{ $project->target_completion_date?->format('d M Y') ?? '—' }}</strong></div></div><div class="progress-large"><div class="progress-copy"><span>Overall project progress</span><strong>{{ number_format((float)$project->progress_percentage,0) }}%</strong></div><div class="progress-line"><span style="width:{{ min(100,max(0,(float)$project->progress_percentage)) }}%"></span></div></div></div><div class="detail-image">@if($project->cover_image_path)<img src="{{ route('public.projects.cover', $project->slug) }}" alt="{{ $project->name }}">@else<div class="empty-photo" style="height:100%">PROJECT OVERVIEW</div>@endif</div></div></div></section>
@php($workflowMilestones = $project->milestones->values())
<section class="workflow-section">
    <div class="wrap">
        <div class="workflow-heading">
            <div>
                <div class="eyebrow">Project delivery workflow · {{ $workflowMilestones->count() }} milestones</div>
                <h2>Overall progress at a glance</h2>
                <p>Follow each stage of the project journey and see how the milestones contribute to delivery.</p>
            </div>
            <div class="workflow-total"><strong>{{ number_format((float) $project->progress_percentage, 0) }}%</strong><span>Overall process</span></div>
        </div>
        <div class="workflow-total-line"><span style="width:{{ min(100, max(0, (float) $project->progress_percentage)) }}%"></span></div>
        <div class="workflow-steps">
            @foreach($workflowMilestones as $workflowIndex => $workflowMilestone)
                <article class="workflow-step">
                    <div class="workflow-step-top"><span class="workflow-number">{{ str_pad($workflowIndex + 1, 2, '0', STR_PAD_LEFT) }}</span><span class="workflow-state">{{ number_format((float) $workflowMilestone->progress_percentage, 0) }}%</span></div>
                    <h3>{{ $workflowMilestone->name }}</h3>
                    <div class="workflow-step-track"><span style="width:{{ min(100, max(0, (float) $workflowMilestone->progress_percentage)) }}%"></span></div>
                    <span class="workflow-step-caption">{{ str_replace('_', ' ', $workflowMilestone->status) }}</span>
                </article>
            @endforeach
        </div>
    </div>
</section>
<section class="section"><div class="wrap"><div class="section-head"><div><div class="eyebrow">Delivery roadmap</div><h2>Project milestones</h2></div></div>@forelse($project->milestones as $milestone)<div class="timeline"><article class="milestone"><h3>{{ $milestone->name }} <span class="pill">{{ str_replace('_',' ',$milestone->status) }}</span></h3><p>{{ $milestone->description }} @if($milestone->current_approved_deadline) · Target {{ $milestone->current_approved_deadline->format('d M Y') }} @endif</p><div class="progress-line" style="max-width:520px"><span style="width:{{ min(100,max(0,(float)$milestone->progress_percentage)) }}%"></span></div><div class="progress-copy" style="max-width:520px"><span>Milestone progress</span><strong>{{ number_format((float)$milestone->progress_percentage,0) }}%</strong></div></article></div>@empty<div class="empty">Milestone information is not available yet.</div>@endforelse</div></section>
@if($photos->isNotEmpty())<section class="section"><div class="wrap"><div class="section-head"><div><div class="eyebrow">Project photography</div><h2>On-site progress</h2></div></div><div class="gallery">@foreach($photos as $photo)<a href="{{ route('public.updates.photo',$photo) }}" target="_blank"><img src="{{ route('public.updates.photo',$photo) }}" alt="Published project progress photograph" loading="lazy"></a>@endforeach</div></div></section>@endif
<section class="section soft"><div class="wrap"><div class="section-head"><div><div class="eyebrow">Project journal</div><h2>Progress updates</h2></div></div><div class="update-list">@forelse($updates as $update)<a class="update-card" href="{{ route('public.updates.show',$update) }}"><div class="update-date">{{ $update->report_date?->format('d M') ?? $update->created_at->format('d M') }}</div><div><h3>{{ $update->title }}</h3><p>{{ $update->milestone?->name ?? 'Project update' }} · {{ ucfirst($update->status) }}</p></div></a>@empty<div class="empty">No reviewed progress updates have been published for this project.</div>@endforelse</div><div style="margin-top:25px">{{ $updates->links() }}</div></div></section>
@endsection
