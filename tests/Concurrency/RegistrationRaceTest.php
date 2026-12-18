<?php

use App\Actions\Registrations\RegisterForEventAction;
use App\Exceptions\AlreadyRegisteredException;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\EventFullException;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Concurrency;
use Illuminate\Support\Facades\DB;

/*
 * SQLite satır kilidini (SELECT ... FOR UPDATE) yok sayar; yarış yalnızca gerçek bir sunucuda sınanabilir.
 * Her istek ayrı bir PHP sürecinde, kendi veritabanı bağlantısıyla çalışır. Süreçler testin verisini
 * görebilsin diye RefreshDatabase'in transaction'ı kullanılmaz, veritabanı her testte yeniden kurulur.
 */
beforeEach(function () {
    if (DB::getDriverName() !== 'mysql') {
        $this->markTestSkipped('Eşzamanlılık testi MySQL gerektirir (bkz. README).');
    }

    $this->artisan('migrate:fresh')->assertSuccessful();
});

afterEach(fn () => RefreshDatabaseState::$migrated = false);

/** Ayrı bir PHP sürecinde çalışacak tek bir kayıt isteği; sonucun adını döndürür. */
function registrationAttempt(int $eventId, int $userId, float $startAt): Closure
{
    return static function () use ($eventId, $userId, $startAt): string {
        $event = Event::findOrFail($eventId);
        $user = User::findOrFail($userId);
        $register = app(RegisterForEventAction::class);

        if (microtime(true) >= $startAt) {
            return 'geç kaldı';
        }

        time_sleep_until($startAt);

        try {
            $register->execute($event, $user);
        } catch (BusinessRuleException $exception) {
            return $exception::class;
        }

        return 'kaydoldu';
    };
}

/**
 * @param  list<int>  $userIds
 * @return array<string, int> Sonuç adı => kaç istekte görüldü
 */
function registerAtTheSameTime(Event $event, array $userIds): array
{
    $startAt = microtime(true) + 5; // CI gibi yavaş makinelerde de tüm süreçler açılıp aynı anda başlasın.

    return array_count_values(Concurrency::driver('process')->run(
        array_map(fn (int $userId) => registrationAttempt($event->id, $userId, $startAt), $userIds),
    ));
}

it('never sells more seats than the capacity', function () {
    $event = Event::factory()->create(['capacity' => 3]);
    $users = User::factory()->count(10)->create();

    $results = registerAtTheSameTime($event, $users->modelKeys());

    expect($event->activeRegistrations()->count())->toBe(3)
        ->and($results)->toEqual(['kaydoldu' => 3, EventFullException::class => 7]);
});

it('registers a user once when the button is clicked several times', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    $results = registerAtTheSameTime($event, array_fill(0, 6, $user->id));

    expect($event->registrations()->count())->toBe(1)
        ->and($results)->toEqual(['kaydoldu' => 1, AlreadyRegisteredException::class => 5]);
});
