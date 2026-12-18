<x-page :title="__('categories.title')" panel>
    <x-slot:actions>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">{{ __('categories.create') }}</a>
    </x-slot>

    @if ($categories->isEmpty())
        <x-empty-state icon="tags">{{ __('categories.empty') }}</x-empty-state>
    @else
        <x-table :headings="[__('categories.name'), __('validation.attributes.description'), __('categories.event_count')]">
            @foreach ($categories as $category)
                <tr>
                    <td class="fw-medium">{{ $category->name }}</td>
                    <td class="text-secondary">{{ $category->description }}</td>
                    <td>{{ $category->events_count }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.categories.edit', $category) }}">{{ __('common.actions.edit') }}</a>
                        <x-confirm-modal
                            class="btn-sm"
                            id="delete-category-{{ $category->id }}"
                            :title="__('categories.delete_title')"
                            :action="route('admin.categories.destroy', $category)"
                            :trigger="__('common.actions.delete')"
                        >
                            {{ __('categories.delete_confirm', ['name' => $category->name]) }}
                        </x-confirm-modal>
                    </td>
                </tr>
            @endforeach
        </x-table>
        {{ $categories->links() }}
    @endif
</x-page>
