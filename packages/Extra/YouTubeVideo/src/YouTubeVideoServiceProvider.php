<?php

namespace Extra\YouTubeVideo;

use Illuminate\Support\ServiceProvider;

class YouTubeVideoServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->loadMigrationsFrom(__DIR__.'/database/migrations');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'youtube-gallery');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/youtube-gallery'),
        ], 'views');

    }

    public function register(): void
    {
        $this->registerConfig();
    }

    protected function registerConfig(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/menu.php', 'menu.admin'
        );
    }
}
