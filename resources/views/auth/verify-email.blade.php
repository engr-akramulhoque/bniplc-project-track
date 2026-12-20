<x-guest-layout>
    <x-authentication-card>
        <div class="auth-card-heading"><div class="auth-icon"><i class="bi bi-envelope-check"></i></div><div><h1>Verify your email</h1><p>One more step to access your workspace.</p></div></div>
        <p class="text-secondary small mb-4">Please verify your work email address using the link sent to your inbox. If you did not receive the email, request another verification link below.</p>
        @if (session('status') == 'verification-link-sent')<div class="alert alert-success">A new verification link has been sent.</div>@endif
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-primary auth-submit w-100" type="submit">Resend verification email</button></form>
        <div class="d-flex justify-content-between mt-3"><a href="{{ route('profile.show') }}" class="small-link">Edit profile</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-link p-0 small-link" type="submit">Sign out</button></form></div>
    </x-authentication-card>
</x-guest-layout>
