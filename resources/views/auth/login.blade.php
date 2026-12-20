<x-guest-layout>
    <x-authentication-card>
        <x-validation-errors class="mb-3" />
        @session('status')<div class="alert alert-success">{{ $value }}</div>@endsession
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3"><label for="email" class="form-label">Work email address</label><div class="input-group auth-input"><span class="input-group-text"><i class="bi bi-envelope"></i></span><input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@bni.com.bd"></div></div>
            <div class="mb-3"><div class="d-flex justify-content-between"><label for="password" class="form-label">Password</label>@if (Route::has('password.request'))<a class="small-link" href="{{ route('password.request') }}">Forgot password?</a>@endif</div><div class="input-group auth-input"><span class="input-group-text"><i class="bi bi-lock"></i></span><input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password"></div></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="remember_me" name="remember"><label class="form-check-label" for="remember_me">Keep me signed in</label></div>
            <button class="btn btn-primary auth-submit w-100" type="submit">Sign in <i class="bi bi-arrow-right ms-2"></i></button>
        </form>
        <div class="auth-note"><i class="bi bi-info-circle me-1"></i> Access is provided by your system administrator. Public registration is disabled.</div>
    </x-authentication-card>
</x-guest-layout>
