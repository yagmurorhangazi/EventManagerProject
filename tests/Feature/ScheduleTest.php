<?php

it('cleans up old records every day', function (string $command) {
    $this->artisan('schedule:list')->expectsOutputToContain($command)->assertSuccessful();
    $this->artisan($command)->assertSuccessful();
})->with(['auth:clear-resets', 'queue:prune-failed']);
