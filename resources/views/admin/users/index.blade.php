<x-page :title="__('users.title')" panel>
    <form class="row g-2 mb-4" method="GET" action="{{ route('admin.users.index') }}" role="search">
        <div class="col-sm-8 col-lg-5">
            <label class="visually-hidden" for="q">{{ __('users.search') }}</label>
            <input class="form-control" type="search" id="q" name="q" value="{{ request('q') }}" placeholder="{{ __('users.search') }}" maxlength="100">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary" type="submit">{{ __('common.actions.search') }}</button>
        </div>
    </form>

    @if ($users->isEmpty())
        <x-empty-state icon="people">{{ __('users.empty') }}</x-empty-state>
    @else
        <x-table :headings="[__('validation.attributes.name'), __('validation.attributes.email'), __('validation.attributes.role'), __('users.joined_at')]">
            @foreach ($users as $user)
                <tr>
                    <td class="fw-medium">
                        {{ $user->name }}
                        @if ($user->trashed())
                            <span class="badge text-bg-secondary">{{ __('users.deleted') }}</span>
                        @endif
                    </td>
                    <td class="text-secondary">{{ $user->email }}</td>
                    <td>{{ $user->role->label() }}</td>
                    <td class="text-nowrap">{{ $user->created_at->isoFormat('LL') }}</td>
                    <td class="text-end text-nowrap">
                        @if ($user->trashed())
                            @can('restore', $user)
                                <form method="POST" action="{{ route('admin.users.restore', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-primary" type="submit">{{ __('users.restore') }}</button>
                                </form>
                            @endcan
                        @else
                            @can('updateRole', $user)
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.edit', $user) }}">{{ __('common.actions.edit') }}</a>
                            @endcan
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table>
        {{ $users->links() }}
    @endif
</x-page>
