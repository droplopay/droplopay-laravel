<?php

namespace DroploPay\Laravel;

use DroploPay\DroploPay as Client;
use Illuminate\Support\ServiceProvider;

class DroploPayServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/droplopay.php', 'droplopay');

        $this->app->singleton(Client::class, function () {
            return new Client(
                (string) config('droplopay.base_url'),
                (string) config('droplopay.api_key'),
                (int) config('droplopay.timeout', 30)
            );
        });

        $this->app->alias(Client::class, 'droplopay');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/droplopay.php' => config_path('droplopay.php'),
            ], 'droplopay-config');
        }
    }
}
