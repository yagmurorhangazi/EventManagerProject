<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Services\AttendeeCsvExporter;

function exportedCsv(Event $event): string
{
    $stream = fopen('php://memory', 'w+');
    (new AttendeeCsvExporter)->write($event, $stream);
    rewind($stream);

    return stream_get_contents($stream);
}

/** @return list<list<string>> Başlık satırı hariç */
function exportedRows(Event $event): array
{
    $lines = array_slice(explode("\n", trim(exportedCsv($event))), 1);

    return array_map(fn (string $line) => str_getcsv($line, ';', escape: ''), $lines);
}

it('writes a file that Turkish Excel opens correctly', function () {
    $this->travelTo('2027-03-05 14:30');
    $user = User::factory()->create(['name' => 'Şule Işık', 'email' => 'sule@example.com']);
    $event = Registration::factory()->for($user)->create()->event;

    expect(exportedCsv($event))->toBe(
        "\xEF\xBB\xBF".'"Ad soyad";"E-posta adresi";"Kayıt tarihi"'."\n".'"Şule Işık";sule@example.com;"05.03.2027 14:30"'."\n"
    );
});

it('does not let a name run as a spreadsheet formula', function (string $name) {
    $event = Registration::factory()->for(User::factory()->state(['name' => $name]))->create()->event;

    expect(exportedRows($event)[0][0])->toBe("'{$name}");
})->with(['=HYPERLINK("http://x.test";"tıkla")', '+90 555', '-1+1', '@SUM(A1)', "\t=1+1"]);

it('keeps separators and quotes inside their cell', function () {
    $event = Registration::factory()->for(User::factory()->state(['name' => 'Ali "Can"; Veli']))->create()->event;

    expect(exportedRows($event)[0])->toHaveCount(3)->{0}->toBe('Ali "Can"; Veli');
});

it('shows when the user last registered, not the registration they gave up', function () {
    $this->travelTo('2027-03-01 10:00');
    $registration = Registration::factory()->cancelled()->create();

    $this->travelTo('2027-03-09 18:45');
    $registration->update(['cancelled_at' => null]);

    expect(exportedRows($registration->event)[0][2])->toBe('09.03.2027 18:45');
});

it('exports every attendee even when they do not fit in one chunk', function () {
    $event = Event::factory()->create(['capacity' => 600]);
    $template = User::factory()->make(['email_verified_at' => null])->getAttributes();
    User::insert(array_map(fn (int $i) => [...$template, 'email' => "kisi{$i}@example.com"], range(1, 501)));
    Registration::insert(User::where('email', 'like', 'kisi%')->pluck('id')->map(fn (int $id) => [
        'event_id' => $event->id, 'user_id' => $id, 'created_at' => now(), 'updated_at' => now(),
    ])->all());

    expect(array_unique(array_column(exportedRows($event), 1)))->toHaveCount(501);
});
