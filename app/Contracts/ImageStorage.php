<?php

namespace App\Contracts;

use Illuminate\Http\UploadedFile;

/** Görsellerin nerede saklandığını (yerel disk, S3, ...) uygulamanın geri kalanından gizler. */
interface ImageStorage
{
    /** @return string Veritabanında saklanacak yol */
    public function store(UploadedFile $image, string $directory): string;

    public function delete(string $path): void;

    public function url(string $path): string;
}
