<?php

namespace App\Actions\Categories;

use App\Models\Category;
use App\Services\SlugGenerator;

class CreateCategoryAction
{
    public function __construct(private readonly SlugGenerator $slugs) {}

    /**
     * @param  array{name: string, description?: string|null}  $data
     */
    public function execute(array $data): Category
    {
        return Category::create([
            ...$data,
            'slug' => $this->slugs->generate(Category::class, $data['name']),
        ]);
    }
}
