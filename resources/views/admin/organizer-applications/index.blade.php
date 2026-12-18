<x-page :title="__('organizer_applications.title')">
    @if ($applications->isEmpty())
        <x-empty-state icon="envelope-open">{{ __('organizer_applications.empty') }}</x-empty-state>
    @else
        <x-table :headings="[__('organizer_applications.applicant'), __('organizer_applications.submitted_at'), __('organizer_applications.status')]">
            @foreach ($applications as $application)
                <tr>
                    <td>
                        <span class="fw-medium">{{ $application->user->name }}</span><br>
                        <span class="text-secondary small">{{ $application->user->email }}</span>
                    </td>
                    <td class="text-nowrap">{{ $application->created_at->isoFormat('LL') }}</td>
                    <td><x-status-badge :status="$application->status" /></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.organizer-applications.show', $application) }}">{{ __('organizer_applications.view') }}</a>
                    </td>
                </tr>
            @endforeach
        </x-table>
        {{ $applications->links() }}
    @endif
</x-page>
