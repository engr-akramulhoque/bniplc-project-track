<x-app-layout><x-slot name="header">Edit Project Update</x-slot>
<div class="mb-3"><div class="small text-secondary">{{ $update->reference_number }} · {{ $project->name }} / {{ $milestone->name }}</div><h1 class="h4 fw-bold">Edit update</h1></div>
<form method="POST" action="{{ route('projects.milestones.updates.update',[$project,$milestone,$update]) }}">@csrf @method('PUT') @include('updates._form')</form></x-app-layout>
