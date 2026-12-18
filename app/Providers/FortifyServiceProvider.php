<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    private const int MIN_PASSWORD_LENGTH = 8;

    /** Aynı IP'den dakikada kabul edilen giriş isteği; farklı e-postalarla yapılan denemeleri de yavaşlatır. */
    private const int LOGIN_REQUESTS_PER_MINUTE = 20;

    /** Aynı IP'den dakikada kabul edilen üye kaydı ve şifre sıfırlama isteği. */
    private const int ACCOUNT_REQUESTS_PER_MINUTE = 5;

    public function boot(): void
    {
        Fortify::viewPrefix('auth.');

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Password::defaults(fn () => Password::min(self::MIN_PASSWORD_LENGTH)->letters()->numbers());

        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('auth-forms', function (Request $request): Limit {
            $route = (string) $request->route()?->getName();

            $maxRequests = match ($route) {
                'login.store' => self::LOGIN_REQUESTS_PER_MINUTE,
                'register.store', 'password.email', 'password.update' => self::ACCOUNT_REQUESTS_PER_MINUTE,
                default => null,
            };

            return $maxRequests === null
                ? Limit::none()
                : Limit::perMinute($maxRequests)->by($route.'|'.$request->ip());
        });
    }
}
