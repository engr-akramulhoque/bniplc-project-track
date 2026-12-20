<x-guest-layout>
    <x-authentication-card>
        <div class="auth-card-heading"><div class="auth-icon"><i class="bi bi-key"></i></div><div><h1>Reset your password</h1><p>We will email you a secure reset link.</p></div></div>
        <p class="text-secondary small mb-4">Enter the work email address associated with your BNI PLC account.</p>
        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        <x-validation-errors class="mb-3" />
        <form method="POST" action="{{ route('password.email') }}">@csrf
            <div class="mb-3"><label class="form-label" for="email">Work email address</label><input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></div>
            <button class="btn btn-primary auth-submit w-100" type="submit">Send reset link <i class="bi bi-arrow-right ms-2"></i></button>
        </form>
        <a href="{{ route('login') }}" class="auth-back-link"><i class="bi bi-arrow-left me-1"></i> Back to sign in</a>
    </x-authentication-card>
</x-guest-layout>
