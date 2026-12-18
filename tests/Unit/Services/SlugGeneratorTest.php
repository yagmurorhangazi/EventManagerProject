<?php

use App\Models\Category;
use App\Services\SlugGenerator;

it('turns Turkish text into a readable slug', function () {
    expect((new SlugGenerator)->generate(Category::class, 'Çağdaş Işık Gösterisi'))->toBe('cagdas-isik-gosterisi');
});

it('adds a number when the slug is taken, even by a deleted record', function () {
    Category::factory()->create(['slug' => 'muzik']);
    Category::factory()->create(['slug' => 'muzik-2'])->delete();

    expect((new SlugGenerator)->generate(Category::class, 'Müzik'))->toBe('muzik-3');
});

it('never returns an empty slug', function () {
    expect((new SlugGenerator)->generate(Category::class, '!!!'))->not->toBeEmpty();
});
