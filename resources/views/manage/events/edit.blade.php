<x-page :title="__('events.edit')" panel>
    <x-card class="form-panel">
        <form method="POST" action="{{ route('manage.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('manage.events._form')
        </form>
    </x-card>
</x-page>
