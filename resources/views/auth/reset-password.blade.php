<x-guest-layout>
    <x-authentication-card>
        <div class="auth-card-heading"><div class="auth-icon"><i class="bi bi-shield-lock"></i></div><div><h1>Choose a new password</h1><p>Secure your account with a new password.</p></div></div>
        <x-validation-errors class="mb-3" />
        <form method="POST" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <div class="mb-3"><label class="form-label" for="email">Work email address</label><input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"></div>
            <div class="mb-3"><label class="form-label" for="password">New password</label><input id="password" class="form-control" type="password" name="password" required autocomplete="new-password"></div>
            <div class="mb-4"><label class="form-label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn btn-primary auth-submit w-100" type="submit">Reset password</button>
        </form>
    </x-authentication-card>
</x-guest-layout>
