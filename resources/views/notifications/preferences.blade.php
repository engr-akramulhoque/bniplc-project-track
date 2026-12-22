<x-app-layout>
    <x-slot name="header">Notification Preferences</x-slot>
    <div class="container-fluid"><div class="card section-card" style="max-width:760px"><form method="POST" action="{{ route('notifications.preferences.update') }}">@csrf @method('PUT')
        <h1 class="h5 fw-bold">Delivery preferences</h1><p class="text-secondary">Choose which notification channels you want to receive. Critical project events remain available in the notification centre when in-app delivery is enabled.</p>
        <div class="form-check form-switch border-top py-3"><input class="form-check-input" type="checkbox" name="in_app_enabled" value="1" id="inApp" @checked($preference->in_app_enabled)><label class="form-check-label fw-semibold" for="inApp">In-app notifications</label><div class="small text-secondary">Show alerts in your ProjectTrack notification centre.</div></div>
        <div class="form-check form-switch border-top py-3"><input class="form-check-input" type="checkbox" name="email_enabled" value="1" id="email" @checked($preference->email_enabled)><label class="form-check-label fw-semibold" for="email">Email notifications</label><div class="small text-secondary">Receive update, feedback, deadline and extension emails at {{ auth()->user()->email }}.</div></div>
        <button class="btn btn-primary mt-3">Save preferences</button>
    </form></div></div>
</x-app-layout>
