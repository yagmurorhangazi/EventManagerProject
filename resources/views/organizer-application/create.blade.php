@use('App\Enums\ApplicationStatus')

<x-page :title="__('organizer_applications.apply_title')">
    <div class="form-panel">
        @if ($latestApplication?->status === ApplicationStatus::Pending)
            <x-card :title="__('organizer_applications.pending_title')">
                <p>{{ __('organizer_applications.pending_lead', ['date' => $latestApplication->created_at->isoFormat('LL')]) }}</p>
                <p class="preserve-lines text-secondary mb-0">{{ $latestApplication->motivation }}</p>
            </x-card>
        @else
            @if ($latestApplication?->status === ApplicationStatus::Rejected)
                <x-alert type="warning">
                    <p class="fw-medium mb-1">{{ __('organizer_applications.rejected_lead') }}</p>
                    <p class="preserve-lines mb-0">{{ $latestApplication->review_note }}</p>
                </x-alert>
            @endif

            <x-card>
                <p class="text-secondary">{{ __('organizer_applications.apply_lead') }}</p>
                <form method="POST" action="{{ route('organizer-application.store') }}">
                    @csrf
                    <x-form.textarea name="motivation" :help="__('organizer_applications.motivation_help')" rows="6" minlength="30" maxlength="1000" required />
                    <button class="btn btn-primary" type="submit">{{ __('organizer_applications.apply_submit') }}</button>
                </form>
            </x-card>
        @endif
    </div>
</x-page>
