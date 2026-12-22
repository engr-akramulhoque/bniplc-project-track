<x-app-layout><x-slot name="header">Create Project Update</x-slot>
<div class="mb-3"><div class="small text-secondary">{{ $project->code }} · {{ $project->name }} / {{ $milestone->code }}</div><h1 class="h4 fw-bold">New update for {{ $milestone->name }}</h1><p class="text-secondary">New updates begin in Draft status with 0.00% progress.</p></div>
<form method="POST" action="{{ route('projects.milestones.updates.store',[$project,$milestone]) }}">@csrf @include('updates._form')</form></x-app-layout>
