<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;

it('makes an account an attendee unless a role is given', function () {
    $user = User::create(['name' => 'Ayşe Yılmaz', 'email' => 'ayse@example.com', 'password' => 'guclu-sifre-1']);

    expect($user->fresh()->role)->toBe(UserRole::Attendee);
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
