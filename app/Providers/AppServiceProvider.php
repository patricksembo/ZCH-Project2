<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole() && request()->hasHeader('Host')) {
            URL::forceRootUrl(request()->getSchemeAndHttpHost());
        }

        foreach ([
            'images/slider',
            'images/about',
            'images/services',
            'images/blog',
            'images/partners',
            'images/background',
            public_path('livewire-tmp'),
            storage_path('app/private/livewire-tmp'),
            storage_path('app/livewire-tmp'),
        ] as $directory) {
            File::ensureDirectoryExists($directory);
        }
    }
}
