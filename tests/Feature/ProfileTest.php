<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('shows the profile, also to unverified users', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee($user->email)
        ->assertSee(__('profile.unverified'));
});

it('updates the name without touching the verification', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('profile.edit'))->followingRedirects()
        ->put(route('user-profile-information.update'), ['name' => 'Yeni Ad', 'email' => $user->email])
        ->assertSee(__('flash.profile-information-updated'));

    expect($user->fresh())->name->toBe('Yeni Ad')->hasVerifiedEmail()->toBeTrue();
    Notification::assertNothingSent();
});

it('asks for verification again when the email changes', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('user-profile-information.update'), ['name' => $user->name, 'email' => 'yeni@example.com'])
        ->assertSessionHasNoErrors();

    expect($user->fresh())->email->toBe('yeni@example.com')->hasVerifiedEmail()->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('refuses an email that belongs to someone else', function () {
    $other = User::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('user-profile-information.update'), ['name' => $user->name, 'email' => $other->email])
        ->assertSessionHasErrorsIn('updateProfileInformation', 'email');
});

it('changes the password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('profile.edit'))->followingRedirects()
        ->put(route('user-password.update'), [
            'current_password' => 'password',
            'password' => 'yeni-sifre-1',
            'password_confirmation' => 'yeni-sifre-1',
        ])->assertSee(__('flash.password-updated'));

    expect(Hash::check('yeni-sifre-1', $user->fresh()->password))->toBeTrue();
});

it('requires the current password to change it', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('profile.edit'))->followingRedirects()
        ->put(route('user-password.update'), [
            'current_password' => 'yanlis',
            'password' => 'yeni-sifre-1',
            'password_confirmation' => 'yeni-sifre-1',
        ])->assertSee(__('validation.current_password'));

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('refuses a password change without a usable current password', function (array $data) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('user-password.update'), [...$data, 'password' => 'yeni-sifre-1', 'password_confirmation' => 'yeni-sifre-1'])
        ->assertSessionHasErrorsIn('updatePassword', 'current_password');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
})->with(['missing' => [[]], 'a list' => [['current_password' => ['password']]]]);
