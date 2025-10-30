<?php

namespace App\Providers;

use App\Services\Sms\Providers\LocalProvider;
use App\Services\Sms\SmsProviderInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(SmsProviderInterface::class, function () {
            return app()->environment('local')
                ? new LocalProvider()
                : new \App\Services\Sms\Providers\FarazSms();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
