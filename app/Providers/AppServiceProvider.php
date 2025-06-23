<?php

namespace App\Providers;

use App\Contracts\SwapiClientInterface;
use App\Services\SwapiClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
		$this->app->bind(
			SwapiClientInterface::class,
			SwapiClient::class
		);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
