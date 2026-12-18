<?php

use App\Actions\Users\DeleteUserAction;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;

it('frees the seats of upcoming events but keeps past attendance', function () {
    $user = User::factory()->create();
    $upcoming = Registration::factory()->for($user)->create();
    $past = Registration::factory()->for($user)->for(Event::factory()->past())->create();
    $someoneElse = Registration::factory()->for($upcoming->event)->create();

    (new DeleteUserAction)->execute($user);

    $this->assertSoftDeleted($user);
    expect($upcoming->fresh()->cancelled_at)->not->toBeNull()
        ->and($past->fresh()->cancelled_at)->toBeNull()
        ->and($someoneElse->fresh()->cancelled_at)->toBeNull();
});
