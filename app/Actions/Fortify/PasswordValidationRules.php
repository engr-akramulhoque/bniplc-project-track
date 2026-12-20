<?php

namespace App\Actions\Fortify;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Get the validation rules used to validate passwords.
     *
     * @return array<int, Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        $policy = app(\App\Services\SystemSettings::class)->get('password_policy', ['min' => 12, 'letters' => true, 'mixed' => true, 'numbers' => true, 'symbols' => true]);
        $rule = Password::min((int) ($policy['min'] ?? 12));
        if ($policy['letters'] ?? true) $rule->letters();
        if ($policy['mixed'] ?? true) $rule->mixedCase();
        if ($policy['numbers'] ?? true) $rule->numbers();
        if ($policy['symbols'] ?? true) $rule->symbols();
        return ['required', 'string', $rule, 'confirmed'];
    }
}
