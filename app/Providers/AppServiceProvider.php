<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isProduction = $this->app->isProduction();

        // N+1 sorgularını ve $fillable dışı atamaları geliştirme sırasında hataya çevirir.
        Model::shouldBeStrict(! $isProduction);

        // migrate:fresh gibi veri silen komutların canlıda çalışmasını engeller.
        DB::prohibitDestructiveCommands($isProduction);

        Date::use(CarbonImmutable::class);

        Paginator::defaultView('pagination');
    }
}
