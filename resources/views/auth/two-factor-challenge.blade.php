<x-guest-layout>
    <x-authentication-card>
        <div class="auth-card-heading"><div class="auth-icon"><i class="bi bi-phone"></i></div><div><h1>Two-factor verification</h1><p>Verify your identity to continue.</p></div></div>
        <div x-data="{ recovery: false }">
            <p class="text-secondary small" x-show="!recovery">Enter the authentication code from your authenticator app.</p>
            <p class="text-secondary small" x-cloak x-show="recovery">Enter one of your saved recovery codes.</p>
            <x-validation-errors class="mb-3" />
            <form method="POST" action="{{ route('two-factor.login') }}">@csrf
                <div class="mb-4" x-show="!recovery"><label for="code" class="form-label">Authentication code</label><input id="code" class="form-control form-control-lg text-center" type="text" inputmode="numeric" name="code" autofocus x-ref="code" autocomplete="one-time-code" placeholder="000000"></div>
                <div class="mb-4" x-cloak x-show="recovery"><label for="recovery_code" class="form-label">Recovery code</label><input id="recovery_code" class="form-control" type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code"></div>
                <button class="btn btn-primary auth-submit w-100" type="submit">Verify and sign in</button>
            </form>
            <button type="button" class="btn btn-link px-0 mt-3 small-link" x-show="!recovery" @click="recovery = true; $nextTick(() => $refs.recovery_code.focus())">Use a recovery code</button>
            <button type="button" class="btn btn-link px-0 mt-3 small-link" x-cloak x-show="recovery" @click="recovery = false; $nextTick(() => $refs.code.focus())">Use an authentication code</button>
        </div>
    </x-authentication-card>
</x-guest-layout>
