<?php

namespace App\Models;

use App\Enums\EventStatus;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property EventStatus $status
 * @property CarbonImmutable $starts_at
 * @property CarbonImmutable $ends_at
 * @property-read int $active_registrations_count withCount('activeRegistrations') ile yüklenir
 */
#[Fillable([
    'category_id',
    'title',
    'slug',
    'description',
    'venue',
    'address',
    'starts_at',
    'ends_at',
    'capacity',
    'cover_image_path',
    'status',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, SoftDeletes;

    public const string COVER_IMAGE_DIRECTORY = 'event-covers';

    /** @var array<string, mixed> */
    protected $attributes = [
        'status' => EventStatus::Draft->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'capacity' => 'integer',
            'status' => EventStatus::class,
        ];
    }

    /**
     * Organizatörün hesabı silinse bile etkinlik sayfası adını göstermeye devam eder.
     *
     * @return BelongsTo<User, $this>
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id')->withTrashed();
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<Registration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Kapasiteden yer tutan kayıtlar. withCount('activeRegistrations') ile doluluk hesaplanır.
     *
     * @return HasMany<Registration, $this>
     */
    public function activeRegistrations(): HasMany
    {
        return $this->registrations()->active();
    }

    /**
     * Etkin kaydı olan kişiler; silinen hesaplar gelmez.
     *
     * @return BelongsToMany<User, $this>
     */
    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'registrations')->wherePivotNull('cancelled_at');
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', EventStatus::Published);
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('starts_at', '>', now());
    }

    /**
     * Süren etkinlikler de dahildir.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function notEnded(Builder $query): void
    {
        $query->where('ends_at', '>', now());
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function ended(Builder $query): void
    {
        $query->where('ends_at', '<=', now());
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $query->when($term, fn (Builder $query, string $term) => $query->whereLike('title', "%{$term}%"));
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function inCategory(Builder $query, ?string $slug): void
    {
        $query->when($slug, fn (Builder $query, string $slug) => $query->whereRelation('category', 'slug', $slug));
    }

    /**
     * Uçlar güne göre kapsayıcıdır; boş bırakılan uç sınırlanmaz.
     *
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function startingBetween(Builder $query, ?CarbonInterface $from, ?CarbonInterface $to): void
    {
        $query
            ->when($from, fn (Builder $query, CarbonInterface $from) => $query->where('starts_at', '>=', $from->startOfDay()))
            ->when($to, fn (Builder $query, CarbonInterface $to) => $query->where('starts_at', '<=', $to->endOfDay()));
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, ?EventStatus $status): void
    {
        $query->when($status, fn (Builder $query, EventStatus $status) => $query->where('status', $status));
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->isNowOrPast();
    }

    /** Kapasiteye bakmaz. Kayıt alınırken asıl denetimi, kilit altında RegisterForEventAction yapar. */
    public function isOpenForRegistration(): bool
    {
        return $this->status === EventStatus::Published && ! $this->hasStarted();
    }

    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->active_registrations_count);
    }

    public function isFull(): bool
    {
        return $this->remainingSeats() === 0;
    }

    /** Aşağı yuvarlanır: tek bir boş yer varken %100 görünmez. */
    public function occupancyPercentage(): int
    {
        return intdiv($this->active_registrations_count * 100, $this->capacity);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
