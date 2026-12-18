<?php

namespace App\Services;

use App\Contracts\ImageStorage;
use Illuminate\Container\Attributes\Storage;
use Illuminate\Contracts\Filesystem\Cloud;
use Illuminate\Http\UploadedFile;
use RuntimeException;

class PublicDiskImageStorage implements ImageStorage
{
    public function __construct(#[Storage('public')] private readonly Cloud $disk) {}

    public function store(UploadedFile $image, string $directory): string
    {
        // putFile rastgele bir ad üretir; kullanıcının verdiği dosya adı hiçbir yerde kullanılmaz.
        $path = $this->disk->putFile($directory, $image);

        if ($path === false) {
            throw new RuntimeException("Görsel \"{$directory}\" klasörüne kaydedilemedi.");
        }

        return $path;
    }

    public function delete(string $path): void
    {
        $this->disk->delete($path);
    }

    public function url(string $path): string
    {
        return $this->disk->url($path);
    }
}
