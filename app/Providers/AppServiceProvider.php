<?php

namespace App\Providers;

use App\Contracts\ImageStorage;
use App\Services\PublicDiskImageStorage;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Mail\Markdown;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private const int REGISTRATION_REQUESTS_PER_MINUTE = 10;

    public function register(): void
    {
        // Görselleri S3'e taşımak için yalnızca bu satır değişir.
        $this->app->bind(ImageStorage::class, PublicDiskImageStorage::class);
    }

    public function boot(): void
    {
        $isProduction = $this->app->isProduction();

        // N+1 sorgularını ve $fillable dışı atamaları geliştirme sırasında hataya çevirir.
        Model::shouldBeStrict(! $isProduction);

        // migrate:fresh gibi veri silen komutların canlıda çalışmasını engeller.
        DB::prohibitDestructiveCommands($isProduction);

        Date::use(CarbonImmutable::class);

        // Etkinlik adına "[tıkla](http://...)" yazan biri, e-postalara bağlantı yerleştiremesin.
        Markdown::withSecuredEncoding();

        Paginator::defaultView('pagination');

        RateLimiter::for('registrations', fn (Request $request): Limit => Limit::perMinute(self::REGISTRATION_REQUESTS_PER_MINUTE)
            ->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())));
    }
}
