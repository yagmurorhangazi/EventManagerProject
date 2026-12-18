<?php

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;

it('seeds a working demo for every role', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::firstWhere('email', DemoSeeder::ADMIN_EMAIL)->role)->toBe(UserRole::Admin)
        ->and(User::firstWhere('email', DemoSeeder::ORGANIZER_EMAIL)->role)->toBe(UserRole::Organizer)
        ->and(User::firstWhere('email', DemoSeeder::ATTENDEE_EMAIL)->role)->toBe(UserRole::Attendee)
        ->and(User::firstWhere('email', DemoSeeder::ATTENDEE_EMAIL)->registrations()->count())->toBe(3)
        ->and(Event::published()->upcoming()->count())->toBeGreaterThan(5);

    $overbooked = Event::withCount('activeRegistrations')->get()
        ->filter(fn (Event $event) => $event->active_registrations_count > $event->capacity);

    expect($overbooked)->toBeEmpty();
});

it('never creates demo accounts in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

    expect(User::count())->toBe(0)->and(Category::count())->toBeGreaterThan(0);
});

it('can seed the categories again without duplicating them', function () {
    $this->seed(CategorySeeder::class);
    $count = Category::count();
    $this->seed(CategorySeeder::class);

    expect(Category::count())->toBe($count);
});
