<?php

use App\Contracts\ImageStorage;
use App\Services\PublicDiskImageStorage;
use Illuminate\Contracts\Filesystem\Cloud;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('stores, serves and deletes images on the public disk', function () {
    Storage::fake('public');
    $images = app(ImageStorage::class);

    expect($images)->toBeInstanceOf(PublicDiskImageStorage::class);

    $path = $images->store(UploadedFile::fake()->image('../../kotu ad.jpg'), 'event-covers');

    Storage::disk('public')->assertExists($path);
    expect($path)->toMatch('#^event-covers/[A-Za-z0-9]{40}\.jpg$#')
        ->and($images->url($path))->toEndWith("/storage/{$path}");

    $images->delete($path);
    Storage::disk('public')->assertMissing($path);
});

it('does not pretend that a failed upload was saved', function () {
    $disk = Mockery::mock(Cloud::class);
    $disk->expects('putFile')->andReturnFalse();

    expect(fn () => (new PublicDiskImageStorage($disk))->store(UploadedFile::fake()->image('a.jpg'), 'event-covers'))
        ->toThrow(RuntimeException::class);
});
