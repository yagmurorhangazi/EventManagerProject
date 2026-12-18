<?php

use App\Models\User;

it('shows the login form', function () {
    $this->get(route('login'))->assertOk()->assertSee(__('auth.login.title'));
});

it('logs a user in regardless of email case', function () {
    $user = User::factory()->create(['email' => 'ayse@example.com']);

    $this->post(route('login.store'), ['email' => 'AYSE@example.com', 'password' => 'password'])
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'yanlis'])
        ->assertSessionHasErrors(['email' => __('auth.failed')]);

    $this->assertGuest();
});

it('locks an account form after five failed attempts', function () {
    $this->freezeTime();
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'yanlis']);
    }

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email' => __('auth.throttle', ['seconds' => 60])]);

    $this->assertGuest();
});

it('slows down attempts that switch between email addresses', function () {
    foreach (range(1, 20) as $attempt) {
        $this->post(route('login.store'), ['email' => "kisi{$attempt}@example.com", 'password' => 'yanlis']);
    }

    $this->post(route('login.store'), ['email' => 'baska@example.com', 'password' => 'yanlis'])
        ->assertTooManyRequests();
});

it('logs a user out', function () {
    $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect('/');

    $this->assertGuest();
});

it('sends guests to the login page', function (string $route) {
    $this->get(route($route))->assertRedirect(route('login'));
})->with(['dashboard', 'profile.edit']);

it('shows the password confirmation form', function () {
    $this->actingAs(User::factory()->create())->get(route('password.confirm'))
        ->assertOk()
        ->assertSee(__('auth.confirm.title'));
});
