<?php

use App\Actions\Events\DeleteEventAction;
use App\Actions\Registrations\RegisterForEventAction;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\SentMessage;

/** @return Collection<int, SentMessage> */
function deliveredMails(): Collection
{
    return Mail::getSymfonyTransport()->messages();
}

function runQueueWorkerOnce(): void
{
    test()->artisan('queue:work', ['--once' => true])->assertSuccessful();
}

it('does not make the visitor wait for the mail server', function () {
    config(['queue.default' => 'database']);
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('events.registration.store', Event::factory()->create()))->assertRedirect();

    expect(deliveredMails())->toBeEmpty()->and(DB::table('jobs')->count())->toBe(1);

    runQueueWorkerOnce();

    expect(deliveredMails())->toHaveCount(1)
        ->and(deliveredMails()->sole()->getEnvelope()->getRecipients()[0]->getAddress())->toBe($user->email)
        ->and(DB::table('jobs')->count())->toBe(0);
});

it('can still describe an event that was deleted before the mail left', function () {
    config(['queue.default' => 'database']);
    $event = Registration::factory()->for(Event::factory(['title' => 'Caz Gecesi']))->create()->event;

    app(DeleteEventAction::class)->execute($event);
    runQueueWorkerOnce();

    expect(deliveredMails()->sole()->getOriginalMessage()->getSubject())->toBe('Etkinlik iptal edildi: Caz Gecesi');
});

it('sends nothing when the registration is rolled back', function () {
    $event = Event::factory()->create();
    $user = User::factory()->create();

    expect(fn () => DB::transaction(function () use ($event, $user) {
        app(RegisterForEventAction::class)->execute($event, $user);

        throw new RuntimeException('geri al');
    }))->toThrow(RuntimeException::class);

    expect($user->isRegisteredFor($event))->toBeFalse()->and(deliveredMails())->toBeEmpty();
});

it('tries again after one and ten minutes when the mail server is down, then gives up', function () {
    $this->freezeSecond();
    config(['queue.default' => 'database', 'mail.default' => 'smtp', 'mail.mailers.smtp.host' => '127.0.0.1', 'mail.mailers.smtp.port' => 1]);
    app(RegisterForEventAction::class)->execute(Event::factory()->create(), User::factory()->create());

    foreach ([60, 600] as $attempt => $delay) {
        runQueueWorkerOnce();

        expect(DB::table('jobs')->sole())
            ->attempts->toBe($attempt + 1)
            ->available_at->toBe(now()->timestamp + $delay);

        $this->travel($delay)->seconds();
    }

    runQueueWorkerOnce();

    expect(DB::table('jobs')->count())->toBe(0)->and(DB::table('failed_jobs')->count())->toBe(1);
});
