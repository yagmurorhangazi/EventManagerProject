<?php

use App\Enums\UserRole;
use App\Models\User;

it('turns an attendee into an organizer at once and opens the event form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('dashboard'))->assertSee(route('become-organizer'));

    $this->followingRedirects()->post(route('become-organizer'))
        ->assertOk()
        ->assertSee(__('flash.became-organizer'))
        ->assertSee(route('manage.events.store'))
        ->assertDontSee(route('become-organizer'));

    expect($user->fresh()->role)->toBe(UserRole::Organizer);
});

it('is neither offered to nor usable by those who can already create events', function (UserRole $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)->get(route('dashboard'))->assertDontSee(route('become-organizer'));
    $this->post(route('become-organizer'))->assertForbidden();

    expect($user->fresh()->role)->toBe($role);
})->with([UserRole::Organizer, UserRole::Admin]);

it('requires a verified account', function () {
    $user = User::factory()->unverified()->create();

    $this->post(route('become-organizer'))->assertRedirect(route('login'));
    $this->actingAs($user)->post(route('become-organizer'))->assertRedirect(route('verification.notice'));

    expect($user->fresh()->role)->toBe(UserRole::Attendee);
});
