<?php

namespace Tests\Support;

use App\Contracts\ImageStorage;
use Illuminate\Http\UploadedFile;

/** Diske dokunmadan çalışan sahte depo; Action'ların yalnızca interface'e bağlı olduğunu da gösterir. */
class InMemoryImageStorage implements ImageStorage
{
    /** @var list<string> */
    public array $paths = [];

    private int $counter = 0;

    public function store(UploadedFile $image, string $directory): string
    {
        return $this->paths[] = $directory.'/'.++$this->counter.'.jpg';
    }

    public function delete(string $path): void
    {
        $this->paths = array_values(array_diff($this->paths, [$path]));
    }

    public function url(string $path): string
    {
        return "memory://{$path}";
    }
}
