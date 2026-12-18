<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Fortify bu işlemlere Form Request yerine ham dizi gönderir. Ortak kurallar,
 * üye kaydı, profil ve şifre işlemlerinde tekrar yazılmasın diye burada tutulur.
 */
trait AccountValidationRules
{
    /**
     * @return array<string, list<mixed>>
     */
    protected function profileRules(?User $ignore = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($ignore)],
        ];
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function passwordRules(): array
    {
        return [
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ];
    }
}
