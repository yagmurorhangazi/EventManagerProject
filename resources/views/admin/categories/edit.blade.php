<x-page :title="__('categories.edit')" panel>
    <x-card class="form-panel">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form')
        </form>
    </x-card>
</x-page>
