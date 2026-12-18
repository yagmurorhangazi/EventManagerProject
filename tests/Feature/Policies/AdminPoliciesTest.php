<?php

use App\Models\Category;
use App\Models\OrganizerApplication;
use App\Models\User;

dataset('non-admins', [
    'organizer' => fn () => User::factory()->organizer()->create(),
    'attendee' => fn () => User::factory()->create(),
]);

it('reserves administration for admins', function () {
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();

    expect($admin->can('viewAny', Category::class))->toBeTrue()
        ->and($admin->can('create', Category::class))->toBeTrue()
        ->and($admin->can('update', Category::factory()->create()))->toBeTrue()
        ->and($admin->can('delete', Category::factory()->create()))->toBeTrue()
        ->and($admin->can('viewAny', User::class))->toBeTrue()
        ->and($admin->can('updateRole', $other))->toBeTrue()
        ->and($admin->can('delete', $other))->toBeTrue()
        ->and($admin->can('restore', $other))->toBeTrue()
        ->and($admin->can('viewAny', OrganizerApplication::class))->toBeTrue()
        ->and($admin->can('review', OrganizerApplication::factory()->create()))->toBeTrue();
});

it('refuses administration to everyone else', function (User $user) {
    $other = User::factory()->create();

    expect($user->can('viewAny', Category::class))->toBeFalse()
        ->and($user->can('create', Category::class))->toBeFalse()
        ->and($user->can('update', Category::factory()->create()))->toBeFalse()
        ->and($user->can('delete', Category::factory()->create()))->toBeFalse()
        ->and($user->can('viewAny', User::class))->toBeFalse()
        ->and($user->can('updateRole', $other))->toBeFalse()
        ->and($user->can('delete', $other))->toBeFalse()
        ->and($user->can('restore', $other))->toBeFalse()
        ->and($user->can('viewAny', OrganizerApplication::class))->toBeFalse()
        ->and($user->can('review', OrganizerApplication::factory()->create()))->toBeFalse();
})->with('non-admins');

it('stops admins from demoting or deleting themselves', function () {
    $admin = User::factory()->admin()->create();

    expect($admin->can('updateRole', $admin))->toBeFalse()
        ->and($admin->can('delete', $admin))->toBeFalse();
});

it('only lets attendees apply to become organizers', function () {
    expect(User::factory()->create()->can('create', OrganizerApplication::class))->toBeTrue()
        ->and(User::factory()->organizer()->create()->can('create', OrganizerApplication::class))->toBeFalse()
        ->and(User::factory()->admin()->create()->can('create', OrganizerApplication::class))->toBeFalse();
});
