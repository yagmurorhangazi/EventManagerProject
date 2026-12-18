<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

beforeEach(fn () => config(['app.debug' => false]));

it('explains every error in Turkish and offers a way back', function (int $status) {
    Route::get('/hata', fn () => abort($status));

    $this->get('/hata')
        ->assertStatus($status)
        ->assertSee([__("errors.{$status}.title"), __("errors.{$status}.message")])
        ->assertSee(route('home'));

    expect(trans()->has("errors.{$status}.title", 'tr', false))->toBeTrue();
})->with([403, 404, 419, 429, 500, 503]);

it('shows the pages for real mistakes', function () {
    $this->get('/boyle-bir-sayfa-yok')->assertNotFound()->assertSee(__('errors.404.title'));

    $this->actingAs(User::factory()->create())->get(route('admin.users.index'))
        ->assertForbidden()
        ->assertSee(__('errors.403.title'));
});

it('does not leak details of an unexpected error', function () {
    Route::get('/hata', fn () => throw new RuntimeException('gizli ayrıntı'));

    $this->get('/hata')->assertInternalServerError()
        ->assertSee(__('errors.500.title'))
        ->assertDontSee('gizli ayrıntı')
        ->assertDontSee('RuntimeException');
});

it('can show the error page while the database is down', function () {
    Route::get('/hata', fn () => abort(500));
    DB::listen(fn () => throw new LogicException('Hata sayfası veritabanına sorgu attı.'));

    $this->actingAs(User::factory()->make(['id' => 1]))->get('/hata')
        ->assertInternalServerError()
        ->assertSee(__('errors.500.title'));
});
