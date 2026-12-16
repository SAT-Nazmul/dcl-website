<?php

namespace App\Providers;

use App\Support\PublicSite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PublicSite::class);
    }

    public function boot(): void
    {
        View::composer(['layouts.frontend', 'frontend.*'], function ($view): void {
            $view->with(app(PublicSite::class)->data());
        });
    }
}
