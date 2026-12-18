<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

it('shows the forgot password form', function () {
    $this->get(route('password.request'))->assertOk()->assertSee(__('auth.forgot.title'));
});

it('emails a reset link that opens the reset form', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->from(route('password.request'))->followingRedirects()
        ->post(route('password.email'), ['email' => $user->email])
        ->assertSee(__('passwords.sent'));

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee($user->email);

        return true;
    });
});

it('resets the password with a valid token', function () {
    $user = User::factory()->create();

    $this->post(route('password.update'), [
        'token' => Password::createToken($user),
        'email' => $user->email,
        'password' => 'yeni-sifre-1',
        'password_confirmation' => 'yeni-sifre-1',
    ])->assertRedirect(route('login'))->assertSessionHas('status', __('passwords.reset'));

    expect(Hash::check('yeni-sifre-1', $user->fresh()->password))->toBeTrue();
});

it('refuses an invalid token', function () {
    $user = User::factory()->create();

    $this->post(route('password.update'), [
        'token' => 'gecersiz',
        'email' => $user->email,
        'password' => 'yeni-sifre-1',
        'password_confirmation' => 'yeni-sifre-1',
    ])->assertSessionHasErrors(['email' => __('passwords.token')]);

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});
