<?php

namespace App\Http\Requests\Category;

use Illuminate\Support\Facades\Gate;

class UpdateCategoryRequest extends CategoryRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('category'));
    }
}
