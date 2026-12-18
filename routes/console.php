<?php

use Illuminate\Support\Facades\Schedule;

// Sunucudaki tek cron satırı dakikada bir "php artisan schedule:run" çağırır, zamanlamayı burası belirler.

// Süresi dolmuş şifre sıfırlama bağlantıları.
Schedule::command('auth:clear-resets')->daily();

// İncelenmesi için bir hafta tutulan, gönderilememiş e-postalar.
Schedule::command('queue:prune-failed', ['--hours' => 24 * 7])->daily();
