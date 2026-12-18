@use('App\Enums\EventStatus')

<x-form.input name="title" :value="$event?->title" maxlength="150" required autofocus />
<x-form.select name="category_id" :options="$categories" :value="$event?->category_id" :placeholder="__('events.choose_category')" required />
<x-form.textarea name="description" :value="$event?->description" rows="8" maxlength="5000" required />

<div class="row gx-3">
    <div class="col-sm-6">
        <x-form.input name="starts_at" type="datetime-local" :value="$event?->starts_at->format('Y-m-d\TH:i')" required />
    </div>
    <div class="col-sm-6">
        <x-form.input name="ends_at" type="datetime-local" :value="$event?->ends_at->format('Y-m-d\TH:i')" required />
    </div>
</div>

<x-form.input name="venue" :value="$event?->venue" :help="__('events.venue_help')" maxlength="150" required />
<x-form.input name="address" :value="$event?->address" maxlength="500" required />
<x-form.input name="capacity" type="number" :value="$event?->capacity" min="1" max="100000" inputmode="numeric" required />
<x-form.input name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" :help="__($event?->cover_image_path ? 'events.cover_replace_help' : 'events.cover_help')" />

{{-- Enter tuşu formdaki ilk düğmeyi çalıştırır; taslak kaydetmek güvenli varsayılandır. --}}
@if ($event?->status === EventStatus::Published)
    <button class="btn btn-primary" type="submit" name="status" value="{{ EventStatus::Published->value }}">{{ __('common.actions.save') }}</button>
@else
    <button class="btn btn-outline-primary" type="submit" name="status" value="{{ EventStatus::Draft->value }}">{{ __('events.save_draft') }}</button>
    <button class="btn btn-primary" type="submit" name="status" value="{{ EventStatus::Published->value }}">{{ __('events.publish') }}</button>
@endif
<a class="btn btn-link" href="{{ $event ? route('events.show', $event) : route('manage.events.index') }}">{{ __('common.actions.cancel') }}</a>
