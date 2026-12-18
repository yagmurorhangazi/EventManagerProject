@use('App\Enums\UserRole')

<x-page :title="$user->name">
    <div class="form-panel">
        <x-card :title="__('users.role_title')" class="mb-4">
            <p class="text-secondary">{{ $user->email }}</p>
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <x-form.select
                    name="role"
                    :value="$user->role->value"
                    :options="collect(UserRole::cases())->mapWithKeys(fn (UserRole $role) => [$role->value => $role->label()])"
                    :help="__('users.role_help')"
                    required
                />
                <button class="btn btn-primary" type="submit">{{ __('common.actions.save') }}</button>
                <a class="btn btn-link" href="{{ route('admin.users.index') }}">{{ __('common.actions.cancel') }}</a>
            </form>
        </x-card>

        @can('delete', $user)
            <x-card :title="__('users.delete_title')">
                <p class="text-secondary">{{ __('users.delete_help') }}</p>
                <x-confirm-modal
                    id="delete-user"
                    :title="__('users.delete_title')"
                    :action="route('admin.users.destroy', $user)"
                    :trigger="__('users.delete')"
                >
                    {{ __('users.delete_confirm', ['name' => $user->name]) }}
                </x-confirm-modal>
            </x-card>
        @endcan
    </div>
</x-page>
