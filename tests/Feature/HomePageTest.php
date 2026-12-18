<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;

it('shows the home page in Turkish', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('lang="tr"', escape: false)
        ->assertSee(__('home.title'));
});

it('puts the next event first and the following ones in the grid', function () {
    Event::factory()->startingAt(now()->addDays(3))->create(['title' => 'Sonraki Konser']);
    Event::factory()->startingAt(now()->addDay())->create(['title' => 'Yarınki Konser']);
    Event::factory()->draft()->create(['title' => 'Taslak Konser']);

    $this->get(route('home'))
        ->assertSeeInOrder([__('home.next_event'), 'Yarınki Konser', __('home.upcoming'), 'Sonraki Konser'])
        ->assertDontSee('Taslak Konser');
});

it('leaves out the grid when there is only one event and says so when there is none', function () {
    $this->get(route('home'))->assertSee(__('home.empty'));

    Event::factory()->create();

    $this->get(route('home'))->assertDontSee(__('home.upcoming'))->assertDontSee(__('home.empty'));
});

it('lists only categories that have something to show, with the number of events', function () {
    $music = Category::factory()->create(['name' => 'Müzik', 'slug' => 'muzik']);
    Event::factory()->count(2)->for($music)->create();
    Event::factory()->past()->for($music)->create();
    Event::factory()->past()->for(Category::factory(['name' => 'Geçmiş Kategori']))->create();

    $this->get(route('home'))
        ->assertSee([route('events.index', ['category' => 'muzik']), 'bi-music-note-beamed', __('home.category_events', ['count' => 2])])
        ->assertDontSee('Geçmiş Kategori');
});

it('invites everyone to organize an event, each through the right door', function () {
    $signUp = route('register', ['role' => 'organizer']);

    $this->get(route('home'))->assertSee($signUp);
    $this->get($signUp)->assertSeeInOrder(['id="role-organizer"', 'checked'], escape: false);

    $this->actingAs(User::factory()->create())->get(route('home'))->assertSee(route('become-organizer'));
    $this->actingAs(User::factory()->organizer()->create())->get(route('home'))->assertSee(route('manage.events.create'));
});
