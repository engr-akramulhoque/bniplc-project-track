<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports & Analytics</h2><p class="text-sm text-gray-500 mt-1">Management reporting across projects, milestones, updates, deadlines and activities.</p></div>
            @can('reports.export')
                <div class="flex flex-wrap gap-2">
                    <a class="px-3 py-2 rounded-md bg-indigo-700 text-white text-sm" href="{{ route('reports.export', array_merge(request()->query(), ['format'=>'pdf'])) }}">Export PDF</a>
                    <a class="px-3 py-2 rounded-md bg-emerald-700 text-white text-sm" href="{{ route('reports.export', array_merge(request()->query(), ['format'=>'excel'])) }}">Export Excel</a>
                    <a class="px-3 py-2 rounded-md bg-gray-700 text-white text-sm" href="{{ route('reports.export', array_merge(request()->query(), ['format'=>'csv'])) }}">Export CSV</a>
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-8"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white shadow-sm sm:rounded-lg p-5 print:hidden">
            <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Report type</label><select name="type" class="w-full rounded-md border-gray-300">@foreach($types as $key=>$label)<option value="{{ $key }}" @selected($type===$key)>{{ $label }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Project</label><select name="project_id" class="w-full rounded-md border-gray-300"><option value="">All accessible projects</option>@foreach($projects as $project)<option value="{{ $project->id }}" @selected(request('project_id')==$project->id)>{{ $project->code }} — {{ $project->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">From date</label><input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-md border-gray-300"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">To date</label><input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-md border-gray-300"></div>
                @if($type==='updates')<div><label class="block text-sm font-medium text-gray-700 mb-1">Update status</label><select name="status" class="w-full rounded-md border-gray-300"><option value="">All statuses</option>@foreach(['draft','submitted','processing','achieved','completed','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ \Illuminate\Support\Str::headline($status) }}</option>@endforeach</select></div>@endif
                <div class="flex gap-2"><button class="px-4 py-2 rounded-md bg-blue-700 text-white">Apply filters</button><a href="{{ route('reports.index', ['type'=>$type]) }}" class="px-4 py-2 rounded-md border">Reset</a></div>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($summary as $label=>$value)<div class="bg-white shadow-sm rounded-lg p-5"><div class="text-sm text-gray-500">{{ $label }}</div><div class="text-2xl font-semibold text-gray-900 mt-1">{{ $value }}</div></div>@empty<div class="text-sm text-gray-500">No summary available.</div>@endforelse
        </div>

        <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
            <div class="p-5 border-b flex flex-wrap justify-between gap-2"><h3 class="font-semibold text-gray-800">{{ $types[$type] }}</h3><span class="text-sm text-gray-500">{{ count($rows) }} record(s)</span></div>
            <div class="overflow-x-auto">
                @if(count($rows))
                    <table class="min-w-full divide-y divide-gray-200 text-sm"><thead class="bg-gray-50"><tr>@foreach(array_keys($rows[0]) as $heading)<th class="px-4 py-3 text-left font-semibold text-gray-600 whitespace-nowrap">{{ $heading }}</th>@endforeach</tr></thead><tbody class="divide-y divide-gray-100">@foreach($rows as $row)<tr class="hover:bg-gray-50">@foreach($row as $value)<td class="px-4 py-3 text-gray-700 align-top">{{ $value }}</td>@endforeach</tr>@endforeach</tbody></table>
                @else
                    <div class="p-12 text-center text-gray-500">No records match the selected report filters.</div>
                @endif
            </div>
            <div class="p-4 border-t text-xs text-gray-500">Generated {{ now()->format(config('projecttrack.date_format', 'd M Y').', h:i A') }} · Data is restricted to projects you are authorized to access.</div>
        </div>
        <div class="print:hidden flex justify-end"><button onclick="window.print()" class="px-4 py-2 rounded-md bg-gray-800 text-white">Print report</button></div>
    </div></div>
    <style>@media print { nav, header, footer, .print\:hidden { display:none !important } body { background:#fff !important } .shadow-sm { box-shadow:none !important } table { font-size:9px } }</style>
</x-app-layout>
