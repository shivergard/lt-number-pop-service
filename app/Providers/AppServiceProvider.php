<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\NumberStackFactoryInterface;
use App\Services\NumberStack\NumberStackFactory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            NumberStackFactoryInterface::class,
            NumberStackFactory::class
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
