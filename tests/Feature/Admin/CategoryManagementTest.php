<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;

beforeEach(fn () => $this->actingAs(User::factory()->admin()->create()));

it('lists categories with their event counts', function () {
    $category = Category::factory()->create(['name' => 'Müzik']);
    Event::factory()->count(3)->for($category)->create();

    $this->get(route('admin.categories.index'))->assertOk()->assertSeeInOrder(['Müzik', '3']);
});

it('creates a category with a slug', function () {
    $this->get(route('admin.categories.create'))->assertOk();

    $this->post(route('admin.categories.store'), ['name' => 'Çocuk Etkinlikleri', 'description' => 'Aileler için.'])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('status', 'category-created');

    expect(Category::sole())->slug->toBe('cocuk-etkinlikleri')->description->toBe('Aileler için.');
});

it('rejects invalid data', function (array $data, string $field) {
    Category::factory()->create(['name' => 'Müzik']);

    $this->post(route('admin.categories.store'), $data)->assertSessionHasErrors($field);

    expect(Category::count())->toBe(1);
})->with([
    'no name' => [[], 'name'],
    'empty name' => [['name' => ''], 'name'],
    'duplicate name' => [['name' => 'Müzik'], 'name'],
    'name too long' => [['name' => str_repeat('a', 101)], 'name'],
    'array as name' => [['name' => ['a']], 'name'],
    'description too long' => [['name' => 'Spor', 'description' => str_repeat('a', 501)], 'description'],
    'array as description' => [['name' => 'Spor', 'description' => ['a']], 'description'],
]);

it('names the field the way the form does', function () {
    $this->post(route('admin.categories.store'), [])
        ->assertSessionHasErrors(['name' => __('validation.required', ['attribute' => __('categories.name')])]);
});

it('does not need a description', function () {
    $this->post(route('admin.categories.store'), ['name' => 'Spor', 'description' => ''])->assertSessionHasNoErrors();

    expect(Category::sole()->description)->toBeNull();
});

it('lets the name of a deleted category be used again', function () {
    Category::factory()->create(['name' => 'Müzik', 'slug' => 'muzik'])->delete();

    $this->post(route('admin.categories.store'), ['name' => 'Müzik'])->assertSessionHasNoErrors();

    expect(Category::sole()->slug)->toBe('muzik-2');
});

it('renames a category without changing its address', function () {
    $category = Category::factory()->create(['name' => 'Müzik', 'slug' => 'muzik']);

    $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Müzik');

    $this->put(route('admin.categories.update', $category), ['name' => 'Canlı Müzik'])
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh())->name->toBe('Canlı Müzik')->slug->toBe('muzik');
});

it('can save a category without changing its name', function () {
    $category = Category::factory()->create();

    $this->put(route('admin.categories.update', $category), ['name' => $category->name, 'description' => 'Yeni'])
        ->assertSessionHasNoErrors();

    expect($category->fresh()->description)->toBe('Yeni');
});

it('deletes an unused category', function () {
    $category = Category::factory()->create();

    $this->delete(route('admin.categories.destroy', $category))->assertSessionHas('status', 'category-deleted');

    $this->assertSoftDeleted($category);
});

it('explains why a category with events cannot be deleted', function () {
    $category = Event::factory()->create()->category;

    $this->from(route('admin.categories.index'))->followingRedirects()
        ->delete(route('admin.categories.destroy', $category))
        ->assertSee(__('business_rules.category_in_use'));

    $this->assertNotSoftDeleted($category);
});

it('escapes category names', function () {
    Category::factory()->create(['name' => '<script>alert(1)</script>']);

    $this->get(route('admin.categories.index'))->assertDontSee('<script>alert(1)</script>', escape: false);
});
