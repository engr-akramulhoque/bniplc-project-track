<x-app-layout>
    <x-slot name="header">My profile & security</x-slot>
    <div class="mb-4"><h1 class="h4 fw-bold mb-1">Account settings</h1><p class="text-secondary small mb-0">Manage your personal information, password and account security.</p></div>
    <div class="row g-4">
        <div class="col-12">
            @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                @livewire('profile.update-profile-information-form')
            @endif
        </div>
        <div class="col-12">
            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                @livewire('profile.update-password-form')
            @endif
        </div>
        <div class="col-12">
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                @livewire('profile.two-factor-authentication-form')
            @endif
        </div>
        <div class="col-12">@livewire('profile.logout-other-browser-sessions-form')</div>
        @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())<div class="col-12">@livewire('profile.delete-user-form')</div>@endif
    </div>
</x-app-layout>
