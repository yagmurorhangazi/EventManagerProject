<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->post(route('login.store'), ['email' => $this->user->email, 'password' => 'password']);
    $this->get(route('dashboard'))->assertOk();
});

/** Test istekleri aynı uygulamayı paylaşır; gerçekte her istek kullanıcıyı oturumdan yeniden yükler. */
function nextRequest(): void
{
    Auth::forgetGuards();
}

it('signs a device out when the password is changed somewhere else', function () {
    $this->user->forceFill(['password' => Hash::make('yeni-sifre-123')])->save();
    nextRequest();

    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();
});

it('keeps the device signed in that changed the password', function () {
    nextRequest();
    $this->put(route('user-password.update'), [
        'current_password' => 'password',
        'password' => 'yeni-sifre-123',
        'password_confirmation' => 'yeni-sifre-123',
    ])->assertSessionHasNoErrors();
    nextRequest();

    $this->get(route('dashboard'))->assertOk();
});

it('confirms the password again before sensitive pages', function () {
    $this->post(route('password.confirm.store'), ['password' => 'yanlis'])->assertSessionHasErrors('password');
    $this->assertFalse(session()->has('auth.password_confirmed_at'));

    $this->post(route('password.confirm.store'), ['password' => 'password'])->assertSessionHasNoErrors();
    $this->assertTrue(session()->has('auth.password_confirmed_at'));
});
