<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;

it('makes new accounts attendees', function () {
    $this->post(route('register.store'), [
        'name' => 'Ayşe Yılmaz',
        'email' => 'ayse@example.com',
        'password' => 'guclu-sifre-1',
        'password_confirmation' => 'guclu-sifre-1',
        'role' => UserRole::Admin->value,
    ]);

    expect(User::sole()->role)->toBe(UserRole::Attendee);
});

it('does not let the role be mass assigned', function () {
    expect(fn () => User::factory()->create()->fill(['role' => UserRole::Admin]))
        ->toThrow(MassAssignmentException::class);
});

it('locks deleted accounts out', function () {
    $user = User::factory()->create();
    $user->delete();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
    $this->assertSoftDeleted($user);
});
