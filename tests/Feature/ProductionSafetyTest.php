<?php

use App\Providers\AppServiceProvider;

function bootProviderIn(string $environment): void
{
    app()->detectEnvironment(fn () => $environment);
    (new AppServiceProvider(app()))->boot();
}

afterEach(fn () => bootProviderIn('testing'));

it('refuses commands that wipe the database in production', function () {
    bootProviderIn('production');

    // --pretend: engel bozulsa bile bu test hiçbir tabloyu silmez.
    $this->artisan('migrate:reset', ['--force' => true, '--pretend' => true])->assertFailed();
});
