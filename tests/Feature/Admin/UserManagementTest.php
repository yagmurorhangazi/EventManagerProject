<?php

use App\Enums\UserRole;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create(['name' => 'Sistem Yöneticisi']);
    $this->actingAs($this->admin);
});

it('finds users by name or email', function () {
    User::factory()->create(['name' => 'Ayşe Yılmaz', 'email' => 'ayse@example.com']);
    User::factory()->create(['name' => 'Mert Kaya', 'email' => 'mert@example.org']);

    $this->get(route('admin.users.index', ['q' => 'Yılmaz']))->assertSee('Ayşe Yılmaz')->assertDontSee('Mert Kaya');
    $this->get(route('admin.users.index', ['q' => 'example.org']))->assertSee('Mert Kaya')->assertDontSee('Ayşe Yılmaz');
    $this->get(route('admin.users.index', ['q' => 'yok-boyle-biri']))->assertSee(__('users.empty'));
});

it('paginates and keeps the search term in the links', function () {
    User::factory()->count(16)->sequence(fn ($sequence) => ['name' => "Kişi {$sequence->index}"])->create();

    $this->get(route('admin.users.index', ['q' => 'Kişi']))
        ->assertSee(__('pagination.summary', ['from' => 1, 'to' => 15, 'total' => 16]))
        ->assertSee('page=2');
});

it('changes the role of a user', function () {
    $user = User::factory()->create();

    $this->get(route('admin.users.edit', $user))->assertOk()->assertSee($user->email);

    $this->put(route('admin.users.update', $user), ['role' => UserRole::Organizer->value])
        ->assertSessionHas('status', 'user-role-updated');

    expect($user->fresh()->role)->toBe(UserRole::Organizer);
});

it('rejects an unknown role', function () {
    $user = User::factory()->create();

    $this->put(route('admin.users.update', $user), ['role' => 'superuser'])->assertSessionHasErrors('role');

    expect($user->fresh()->role)->toBe(UserRole::Attendee);
});

it('does not let admins change or delete their own account', function () {
    $this->put(route('admin.users.update', $this->admin), ['role' => UserRole::Attendee->value])->assertForbidden();
    $this->delete(route('admin.users.destroy', $this->admin))->assertForbidden();

    expect($this->admin->fresh())->role->toBe(UserRole::Admin)->trashed()->toBeFalse();
});

it('deletes and restores a user', function () {
    $user = User::factory()->create(['name' => 'Silinecek Kişi']);

    $this->delete(route('admin.users.destroy', $user))->assertSessionHas('status', 'user-deleted');
    $this->assertSoftDeleted($user);

    $this->get(route('admin.users.index'))->assertSeeInOrder(['Silinecek Kişi', __('users.deleted'), __('users.restore')]);

    $this->patch(route('admin.users.restore', $user))->assertSessionHas('status', 'user-restored');
    $this->assertNotSoftDeleted($user);
});
