<?php

namespace App\Actions\Categories;

use App\Exceptions\CategoryInUseException;
use App\Models\Category;

class DeleteCategoryAction
{
    /**
     * @throws CategoryInUseException
     */
    public function execute(Category $category): void
    {
        if ($category->events()->exists()) {
            throw new CategoryInUseException;
        }

        $category->delete();
    }
}
