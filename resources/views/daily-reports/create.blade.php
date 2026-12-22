<x-app-layout><x-slot name="header">Create Daily Progress Report</x-slot>
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h4 fw-bold mb-1">New Daily Report</h1><div class="text-secondary small">Record project activity, achievements and supporting evidence.</div></div></div>
<form method="POST" action="{{ route('daily-reports.store') }}" enctype="multipart/form-data">@csrf @include('daily-reports._form')</form>
</x-app-layout>
