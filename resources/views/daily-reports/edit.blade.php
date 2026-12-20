<x-app-layout><x-slot name="header">Edit Daily Progress Report</x-slot>
<div class="mb-4"><div class="small text-secondary">{{ $report->reference_number }}</div><h1 class="h4 fw-bold mb-1">Edit Daily Report</h1></div>
<form method="POST" action="{{ route('daily-reports.update',$report) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('daily-reports._form')</form>
</x-app-layout>
