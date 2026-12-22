<x-app-layout>
    <x-slot name="header">Notification Centre</x-slot>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div><h1 class="h4 fw-bold mb-1">Your notifications</h1><div class="text-secondary small">{{ $unreadCount }} unread notification(s)</div></div>
            <div class="d-flex gap-2"><a href="{{ route('notifications.preferences') }}" class="btn btn-outline-secondary">Preferences</a><form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-primary">Mark all as read</button></form></div>
        </div>
        <div class="card section-card"><div class="list-group list-group-flush">
            @forelse($notifications as $notification)
                <div class="list-group-item py-3 {{ $notification->read_at ? '' : 'bg-light' }}"><div class="d-flex justify-content-between gap-3"><div class="flex-grow-1"><div class="d-flex align-items-center gap-2"><strong>{{ $notification->data['subject'] ?? ucfirst(str_replace('_',' ',$notification->data['type'] ?? 'Notification')) }}</strong>@if(!$notification->read_at)<span class="badge text-bg-primary">New</span>@endif</div><div class="text-secondary mt-1">{{ $notification->data['message'] ?? 'You have a new ProjectTrack notification.' }}</div><div class="small text-secondary mt-2">{{ $notification->created_at->format(config('projecttrack.date_format', 'd M Y').', h:i A') }}</div></div><form method="POST" action="{{ route('notifications.read',$notification->id) }}">@csrf<button class="btn btn-sm btn-outline-primary">{{ $notification->read_at ? 'Open' : 'View' }}</button></form></div></div>
            @empty<div class="text-center text-secondary py-5">You are all caught up. No notifications yet.</div>@endforelse
        </div><div class="p-3">{{ $notifications->links() }}</div></div>
    </div>
</x-app-layout>
