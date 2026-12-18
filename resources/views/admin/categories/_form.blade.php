<x-form.input name="name" :label="__('categories.name')" :value="$category?->name" maxlength="100" required autofocus />
<x-form.textarea name="description" :value="$category?->description" maxlength="500" />
<button class="btn btn-primary" type="submit">{{ __('common.actions.save') }}</button>
<a class="btn btn-link" href="{{ route('admin.categories.index') }}">{{ __('common.actions.cancel') }}</a>
