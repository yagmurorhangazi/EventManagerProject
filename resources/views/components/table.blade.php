@props(['headings'])

<div class="card">
    {{-- position-relative: visually-hidden başlık kaydırma alanının dışına taşıp sayfayı genişletmesin. --}}
    <div class="table-responsive position-relative">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    @foreach ($headings as $heading)
                        <th scope="col" class="text-secondary fw-medium">{{ $heading }}</th>
                    @endforeach
                    <th scope="col"><span class="visually-hidden">{{ __('common.actions.label') }}</span></th>
                </tr>
            </thead>
            <tbody>{{ $slot }}</tbody>
        </table>
    </div>
</div>
