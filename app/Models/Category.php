<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read int $upcoming_events_count Ana sayfada withCount ile yüklenir
 */
#[Fillable(['name', 'slug', 'description'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, SoftDeletes;

    /** Başlangıç kategorilerinin (CategorySeeder) simgeleri; sonradan eklenenler genel simgeyi alır. */
    private const array ICONS = [
        'muzik' => 'music-note-beamed',
        'teknoloji' => 'cpu',
        'sanat' => 'palette',
        'spor' => 'trophy',
        'atolye' => 'tools',
        'yeme-icme' => 'cup-hot',
    ];

    private const string DEFAULT_ICON = 'calendar2-event';

    /** resources/scss/app.scss içindeki $category-colors listesinin uzunluğu. */
    private const int COLOR_COUNT = 6;

    /**
     * @return HasMany<Event, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /** Bootstrap Icons adı. */
    public function icon(): string
    {
        return self::ICONS[$this->slug] ?? self::DEFAULT_ICON;
    }

    public function colorIndex(): int
    {
        return $this->id % self::COLOR_COUNT;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
