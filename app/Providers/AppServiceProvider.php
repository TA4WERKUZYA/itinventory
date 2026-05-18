<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Tenancy\TenantManager::class);
    }

    public function boot(): void
    {
        //
    }
}
