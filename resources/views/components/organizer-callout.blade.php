{{-- Etkinlik düzenlemeye çağrı. Düğme kişiye göre değişir: katılımcı organizatör olur, organizatör forma, ziyaretçi üye kaydına gider. --}}
@props(['lead', 'kicker' => null])

<section {{ $attributes->class('organizer-callout') }}>
    <div class="organizer-callout-icon"><i class="bi bi-stars" aria-hidden="true"></i></div>
    <div class="organizer-callout-copy">
        @if ($kicker)
            <p class="dashboard-section-kicker">{{ $kicker }}</p>
        @endif
        <h2>{{ __('dashboard.become_organizer_title') }}</h2>
        <p>{{ $lead }}</p>
    </div>
    @can('becomeOrganizer', App\Models\User::class)
        <form method="POST" action="{{ route('become-organizer') }}">
            @csrf
            <button class="btn btn-light" type="submit">{{ __('dashboard.become_organizer') }}</button>
        </form>
    @else
        <a class="btn btn-light" href="{{ auth()->check() ? route('manage.events.create') : route('register', ['role' => App\Enums\UserRole::Organizer]) }}">{{ __('events.create') }}</a>
    @endcan
</section>
