<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Arr;

it('runs in Turkish and in the Istanbul time zone', function () {
    expect(app()->getLocale())->toBe('tr')
        ->and(config('app.timezone'))->toBe('Europe/Istanbul')
        ->and(now()->timezoneName)->toBe('Europe/Istanbul');
});

it('translates every framework message', function (string $file) {
    $frameworkRoot = dirname((new ReflectionClass(Application::class))->getFileName(), 2);
    $keys = fn (array $lines): array => array_keys(Arr::dot(Arr::except($lines, ['custom', 'attributes'])));

    $missing = array_diff(
        $keys(require "{$frameworkRoot}/Translation/lang/en/{$file}.php"),
        $keys(require lang_path("tr/{$file}.php")),
    );

    expect($missing)->toBeEmpty();
})->with(['auth', 'pagination', 'passwords', 'validation']);
