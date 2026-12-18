<?php

namespace App\Actions\Fortify;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use AccountValidationRules;

    /**
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $validated = Validator::make($input, [
            ...$this->profileRules(),
            ...$this->passwordRules(),
            // Formu elle değiştiren biri kendini yönetici yapamasın.
            'role' => ['required', Rule::enum(UserRole::class)->only(UserRole::availableAtSignup())],
        ])->validate();

        $user = new User(Arr::except($validated, 'role'));
        $user->forceFill(['role' => $validated['role']])->save();

        return $user;
    }
}
