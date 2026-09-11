<?php

namespace App\Providers;

use App\Services\Auth\ApiTokenDelivery;
use App\Services\Auth\SpaTokenDelivery;
use App\Services\Auth\TokenDeliveryStrategy;
use App\Services\JwtAuthService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TokenDeliveryStrategy::class, function ($app) {
            return $app['request']->cookie('token_payload') !== null
                ? new SpaTokenDelivery
                : new ApiTokenDelivery;
        });

        $this->app->when(JwtAuthService::class)
            ->needs(UserProvider::class)
            ->give(fn ($app) => $app['auth']->createUserProvider('usuarios'));
    }

    public function boot(): void
    {
        ResetPassword::createUrlUsing(
            function (object $notifiable, string $token) {
                return config('app.frontend_url')
                    .'/reset-password?token='.$token
                    .'&email='.urlencode(
                        $notifiable->getEmailForPasswordReset()
                    );
            }
        );
    }
}
