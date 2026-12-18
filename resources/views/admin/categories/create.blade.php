<x-page :title="__('categories.create')" panel>
    <x-card class="form-panel">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            @include('admin.categories._form', ['category' => null])
        </form>
    </x-card>
</x-page>
