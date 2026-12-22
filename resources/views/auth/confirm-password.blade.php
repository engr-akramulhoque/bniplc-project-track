<x-guest-layout>
    <x-authentication-card>
        <div class="auth-card-heading"><div class="auth-icon"><i class="bi bi-lock"></i></div><div><h1>Confirm your password</h1><p>This is a secure area of the application.</p></div></div>
        <x-validation-errors class="mb-3" />
        <form method="POST" action="{{ route('password.confirm') }}">@csrf
            <div class="mb-4"><label for="password" class="form-label">Current password</label><input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" autofocus></div>
            <button class="btn btn-primary auth-submit w-100" type="submit">Confirm password</button>
        </form>
    </x-authentication-card>
</x-guest-layout>
