<?php

use App\Enums\ApplicationStatus;
use App\Enums\EventStatus;
use App\Enums\UserRole;

it('only allows moving forward through the event lifecycle', function (EventStatus $from, array $allowed) {
    $reachable = array_filter(EventStatus::cases(), fn (EventStatus $next) => $from->canTransitionTo($next));

    expect(array_values($reachable))->toBe($allowed);
})->with([
    'draft' => [EventStatus::Draft, [EventStatus::Published]],
    'published' => [EventStatus::Published, [EventStatus::Cancelled]],
    'cancelled' => [EventStatus::Cancelled, []],
]);

it('has a Turkish label for every enum case', function (UserRole|EventStatus|ApplicationStatus $case) {
    expect($case->label())->not->toStartWith('enums.');
})->with([...UserRole::cases(), ...EventStatus::cases(), ...ApplicationStatus::cases()]);

it('offers the cases as options for a select box', function () {
    expect(EventStatus::options())->toBe(['draft' => 'Taslak', 'published' => 'Yayında', 'cancelled' => 'İptal edildi']);
});
