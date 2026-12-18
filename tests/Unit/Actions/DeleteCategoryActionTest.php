<?php

use App\Actions\Categories\DeleteCategoryAction;
use App\Exceptions\CategoryInUseException;
use App\Models\Category;
use App\Models\Event;

it('deletes an unused category', function () {
    $category = Category::factory()->create();

    (new DeleteCategoryAction)->execute($category);

    $this->assertSoftDeleted($category);
});

it('refuses to delete a category that still has events', function () {
    $event = Event::factory()->create();

    expect(fn () => (new DeleteCategoryAction)->execute($event->category))->toThrow(CategoryInUseException::class);

    $this->assertNotSoftDeleted($event->category);
});
