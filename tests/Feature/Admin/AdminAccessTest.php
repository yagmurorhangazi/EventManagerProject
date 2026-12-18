<?php

use App\Enums\ApplicationStatus;
use App\Models\Category;
use App\Models\OrganizerApplication;
use App\Models\User;

// Geçersiz veriyle de 403 dönmeli: yetki, doğrulamadan önce denetlenir.
dataset('admin requests', [
    'list all events' => ['get', fn () => route('admin.events.index')],
    'list categories' => ['get', fn () => route('admin.categories.index')],
    'new category form' => ['get', fn () => route('admin.categories.create')],
    'store category' => ['post', fn () => route('admin.categories.store')],
    'edit category form' => ['get', fn () => route('admin.categories.edit', Category::factory()->create())],
    'update category' => ['put', fn () => route('admin.categories.update', Category::factory()->create())],
    'delete category' => ['delete', fn () => route('admin.categories.destroy', Category::factory()->create())],
    'list users' => ['get', fn () => route('admin.users.index')],
    'edit user form' => ['get', fn () => route('admin.users.edit', User::factory()->create())],
    'update user role' => ['put', fn () => route('admin.users.update', User::factory()->create())],
    'delete user' => ['delete', fn () => route('admin.users.destroy', User::factory()->create())],
    'restore user' => ['patch', fn () => route('admin.users.restore', tap(User::factory()->create())->delete())],
    'list applications' => ['get', fn () => route('admin.organizer-applications.index')],
    'show application' => ['get', fn () => route('admin.organizer-applications.show', OrganizerApplication::factory()->create())],
    'review application' => ['put', fn () => route('admin.organizer-applications.update', OrganizerApplication::factory()->create())],
]);

it('answers attendees and organizers with 403', function (string $method, string $url) {
    $this->actingAs(User::factory()->create())->{$method}($url)->assertForbidden();
    $this->actingAs(User::factory()->organizer()->create())->{$method}($url)->assertForbidden();
})->with('admin requests');

it('sends guests to the login page', function (string $method, string $url) {
    $this->{$method}($url)->assertRedirect(route('login'));
})->with('admin requests');

it('shows the admin menu only to admins', function () {
    $this->actingAs(User::factory()->admin()->create())->get(route('dashboard'))->assertSee(route('admin.users.index'));
    $this->actingAs(User::factory()->organizer()->create())->get(route('dashboard'))->assertDontSee(route('admin.users.index'));
});

it('does not let an application be put back to pending', function () {
    $application = OrganizerApplication::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('admin.organizer-applications.update', $application), ['status' => ApplicationStatus::Pending->value])
        ->assertSessionHasErrors('status');
});
