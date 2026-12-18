<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\RegistrationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property CarbonImmutable|null $cancelled_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable(['user_id', 'cancelled_at'])]
class Registration extends Model
{
    /** @use HasFactory<RegistrationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cancelled_at' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Geçmiş etkinliklerin katılımcı listesi, silinen hesapları da gösterebilmeli.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function isActive(): bool
    {
        return $this->cancelled_at === null;
    }

    /**
     * Etkin bir kaydın yapıldığı an. İptalden sonra yeniden kayıt olunca aynı satır güncellendiği için
     * created_at ilk kaydı, updated_at son kaydı gösterir.
     */
    public function registeredAt(): CarbonImmutable
    {
        return $this->updated_at;
    }

    /**
     * @param  Builder<$this>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereNull('cancelled_at');
    }
}
