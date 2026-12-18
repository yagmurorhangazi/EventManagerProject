<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Uygulamanın tüm e-postaları için ortak gönderim kuralları: kuyruktan gider, transaction geri
 * alınırsa hiç gitmez, posta sunucusu yanıt vermezse yeniden denenir.
 */
abstract class QueuedMailNotification extends Notification implements ShouldQueueAfterCommit
{
    use Queueable;

    public int $tries = 3;

    abstract public function toMail(User $notifiable): MailMessage;

    /**
     * @return list<string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    /**
     * @return list<int> Denemeler arasındaki bekleme (saniye)
     */
    public function backoff(): array
    {
        return [60, 600];
    }
}
