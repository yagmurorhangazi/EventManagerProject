<?php

use App\Enums\EventStatus;
use App\Models\Category;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->organizer = User::factory()->organizer()->create();
});

function eventForm(array $overrides = []): array
{
    return [
        'title' => 'Caz Gecesi',
        'category_id' => Category::factory()->create()->id,
        'description' => 'Canlı müzik.',
        'venue' => 'İskele Sahne',
        'address' => 'Beşiktaş / İstanbul',
        'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        'ends_at' => now()->addWeek()->addHours(2)->format('Y-m-d\TH:i'),
        'capacity' => 40,
        'status' => EventStatus::Published->value,
        ...$overrides,
    ];
}

/** Laravel'in sahte dosyaları türü addan bildirir; içerik denetimini sınamak için diskteki gerçek dosya gerekir. */
function realUpload(string $name, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'upload');
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, 'image/jpeg', test: true);
}

it('lists only the events of the organizer', function () {
    Event::factory()->for($this->organizer, 'organizer')->create(['title' => 'Benim Etkinliğim']);
    Event::factory()->create(['title' => 'Başkasının Etkinliği']);

    $this->actingAs($this->organizer)->get(route('manage.events.index'))
        ->assertOk()
        ->assertSee('Benim Etkinliğim')
        ->assertDontSee('Başkasının Etkinliği');
});

it('creates an event with a cover image', function () {
    $this->actingAs($this->organizer)->get(route('manage.events.create'))->assertOk();

    $this->post(route('manage.events.store'), eventForm(['cover_image' => UploadedFile::fake()->image('kapak.png', 1200, 600)]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('events.show', 'caz-gecesi'));

    $event = Event::sole();

    expect($event)->organizer_id->toBe($this->organizer->id)->status->toBe(EventStatus::Published);
    Storage::disk('public')->assertExists($event->cover_image_path);
    $this->get(route('events.show', $event))->assertSee($event->cover_image_path);
});

it('can save an event as a draft', function () {
    $this->actingAs($this->organizer)
        ->post(route('manage.events.store'), eventForm(['status' => EventStatus::Draft->value]))
        ->assertSessionHasNoErrors();

    expect(Event::sole()->status)->toBe(EventStatus::Draft);
});

it('rejects invalid event data', function (array $overrides, string $field) {
    $this->actingAs($this->organizer)
        ->post(route('manage.events.store'), eventForm($overrides))
        ->assertSessionHasErrors($field);

    expect(Event::count())->toBe(0);
})->with([
    'no title' => [['title' => ''], 'title'],
    'title too long' => [['title' => str_repeat('a', 151)], 'title'],
    'description too long' => [['description' => str_repeat('a', 5001)], 'description'],
    'venue too long' => [['venue' => str_repeat('a', 151)], 'venue'],
    'address too long' => [['address' => str_repeat('a', 501)], 'address'],
    'unknown category' => [['category_id' => 999], 'category_id'],
    'deleted category' => [fn () => ['category_id' => tap(Category::factory()->create())->delete()->id], 'category_id'],
    'start in the past' => [fn () => ['starts_at' => now()->subHour()->format('Y-m-d\TH:i')], 'starts_at'],
    'end before start' => [fn () => ['ends_at' => now()->addDay()->format('Y-m-d\TH:i')], 'ends_at'],
    'start without a time' => [['starts_at' => '2099-01-01'], 'starts_at'],
    'end without a time' => [['ends_at' => '2099-01-01'], 'ends_at'],
    'zero capacity' => [['capacity' => 0], 'capacity'],
    'absurd capacity' => [['capacity' => 100_001], 'capacity'],
    'created as cancelled' => [['status' => EventStatus::Cancelled->value], 'status'],
    'unknown status' => [['status' => 'live'], 'status'],
    'svg disguised as jpg' => [fn () => ['cover_image' => realUpload('a.jpg', '<svg xmlns="http://www.w3.org/2000/svg"><script/></svg>')], 'cover_image'],
    'php file disguised as jpg' => [fn () => ['cover_image' => realUpload('a.jpg', '<?php echo 1;')], 'cover_image'],
    'gif cover' => [fn () => ['cover_image' => UploadedFile::fake()->image('a.gif')], 'cover_image'],
    'cover too large' => [fn () => ['cover_image' => UploadedFile::fake()->image('a.jpg')->size(2049)], 'cover_image'],
]);

it('requires every field of the form', function (string $field) {
    $this->actingAs($this->organizer)
        ->post(route('manage.events.store'), Arr::except(eventForm(), $field))
        ->assertSessionHasErrors($field);
})->with(['title', 'category_id', 'description', 'venue', 'address', 'starts_at', 'ends_at', 'capacity', 'status']);

it('answers a list in place of a single value with an error message, not a crash', function (string $field) {
    $form = eventForm();

    $this->actingAs($this->organizer)
        ->post(route('manage.events.store'), [...$form, $field => [$form[$field]]])
        ->assertSessionHasErrors($field);
})->with(['title', 'category_id', 'description', 'venue', 'address']);

it('updates an event without changing its address', function () {
    $event = Event::factory()->for($this->organizer, 'organizer')->create(['slug' => 'eski-adres']);

    $this->actingAs($this->organizer)->get(route('manage.events.edit', $event))->assertOk()->assertSee($event->title);

    $this->put(route('manage.events.update', $event), eventForm(['title' => 'Yeni Başlık']))
        ->assertRedirect(route('events.show', 'eski-adres'))
        ->assertSessionHas('status', 'event-updated');

    expect($event->fresh()->title)->toBe('Yeni Başlık');
});

it('can correct the text of an event that already took place', function () {
    $event = Event::factory()->past()->for($this->organizer, 'organizer')->create();

    $this->actingAs($this->organizer)->put(route('manage.events.update', $event), eventForm([
        'starts_at' => $event->starts_at->format('Y-m-d\TH:i'),
        'ends_at' => $event->ends_at->format('Y-m-d\TH:i'),
    ]))->assertSessionHasNoErrors();
});

it('explains why the capacity cannot go below the registrations', function () {
    $event = Event::factory()->for($this->organizer, 'organizer')->create();
    Registration::factory()->count(2)->for($event)->create();

    $this->actingAs($this->organizer)->from(route('manage.events.edit', $event))->followingRedirects()
        ->put(route('manage.events.update', $event), eventForm(['capacity' => 1]))
        ->assertSee(__('business_rules.capacity_below_registrations'));

    expect($event->fresh()->capacity)->toBe(50);
});

it('cancels an event once', function () {
    $event = Event::factory()->for($this->organizer, 'organizer')->create();

    $this->actingAs($this->organizer)->patch(route('manage.events.cancel', $event))
        ->assertSessionHas('status', 'event-cancelled');
    expect($event->fresh()->status)->toBe(EventStatus::Cancelled);

    $this->patch(route('manage.events.cancel', $event))->assertForbidden();
    $this->get(route('manage.events.edit', $event))->assertForbidden();
});

it('does not cancel an event that has already started', function () {
    $event = Event::factory()->past()->for($this->organizer, 'organizer')->create();

    $this->actingAs($this->organizer)->patch(route('manage.events.cancel', $event))->assertForbidden();
});

it('deletes an event', function () {
    $event = Event::factory()->for($this->organizer, 'organizer')->create();

    $this->actingAs($this->organizer)->delete(route('manage.events.destroy', $event))
        ->assertSessionHas('status', 'event-deleted');

    $this->assertSoftDeleted($event);
});

dataset('requests for someone else\'s event', [
    'edit form' => ['get', 'manage.events.edit'],
    'update' => ['put', 'manage.events.update'],
    'cancel' => ['patch', 'manage.events.cancel'],
    'delete' => ['delete', 'manage.events.destroy'],
]);

it('answers requests for someone else\'s event with 403', function (string $method, string $route) {
    $event = Event::factory()->create();

    $this->actingAs($this->organizer)->{$method}(route($route, $event))->assertForbidden();
    $this->actingAs(User::factory()->create())->{$method}(route($route, $event))->assertForbidden();

    expect($event->fresh())->status->toBe(EventStatus::Published)->trashed()->toBeFalse();
})->with('requests for someone else\'s event');

it('keeps attendees and guests away from event management', function (string $method, string $route) {
    $this->{$method}(route($route))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->{$method}(route($route))->assertForbidden();
})->with([
    'list' => ['get', 'manage.events.index'],
    'create form' => ['get', 'manage.events.create'],
    'store' => ['post', 'manage.events.store'],
]);

it('lets admins see, edit and cancel every event', function () {
    $event = Event::factory()->create(['title' => 'Başkasının Etkinliği']);
    Event::factory()->draft()->create(['title' => 'Bir Taslak']);

    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.events.index'))->assertOk()->assertSee(['Başkasının Etkinliği', 'Bir Taslak', $event->organizer->name]);
    $this->get(route('admin.events.index', ['status' => 'draft', 'q' => 'bir']))->assertSee('Bir Taslak')->assertDontSee('Başkasının Etkinliği');

    $this->put(route('manage.events.update', $event), eventForm(['title' => 'Düzeltilmiş']))->assertSessionHasNoErrors();
    expect($event->fresh())->title->toBe('Düzeltilmiş')->organizer_id->toBe($event->organizer_id);

    $this->patch(route('manage.events.cancel', $event))->assertSessionHas('status', 'event-cancelled');
});

it('filters the list of all events by status and title separately', function () {
    Event::factory()->draft()->create(['title' => 'Bahar Şenliği']);
    Event::factory()->create(['title' => 'Kış Konseri']);
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.events.index', ['status' => 'draft']))->assertSee('Bahar Şenliği')->assertDontSee('Kış Konseri');
    $this->get(route('admin.events.index', ['q' => 'konser']))->assertSee('Kış Konseri')->assertDontSee('Bahar Şenliği');
    $this->get('/admin/events?q=&status=')->assertOk()->assertSee(['Bahar Şenliği', 'Kış Konseri']);
});

it('refuses invalid filters on the list of all events', function (array $query, string $field) {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.events.index', $query))
        ->assertSessionHasErrors($field);
})->with([
    'unknown status' => [['status' => 'live'], 'status'],
    'array as search' => [['q' => ['a']], 'q'],
    'search too long' => [['q' => str_repeat('a', 101)], 'q'],
]);
