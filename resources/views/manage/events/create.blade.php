<x-page :title="__('events.create')" panel>
    <x-card class="form-panel">
        <form method="POST" action="{{ route('manage.events.store') }}" enctype="multipart/form-data">
            @csrf
            @include('manage.events._form', ['event' => null])
        </form>
    </x-card>
</x-page>
