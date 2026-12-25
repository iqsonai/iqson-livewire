<?php

declare(strict_types=1);

namespace IQSon\Livewire;

use Illuminate\Support\ServiceProvider;
use IQSon\Client;
use Livewire\Livewire;

class IQSonServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/iqson.php', 'iqson');

        // Built on first use, so a missing key only fails where the client is needed.
        $this->app->singleton(Client::class, static function ($app): Client {
            $config = (array) $app['config']->get('iqson', []);

            return new Client(
                isset($config['api_key']) ? (string) $config['api_key'] : null,
                array_filter([
                    'base_url' => $config['base_url'] ?? null,
                    'model' => $config['model'] ?? null,
                    'timeout' => $config['timeout'] ?? null,
                ], static fn ($value): bool => $value !== null && $value !== ''),
            );
        });
        $this->app->alias(Client::class, 'iqson');
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'iqson');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'iqson');

        Livewire::component('iqson-chat', Chat::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__ . '/../config/iqson.php' => config_path('iqson.php')], 'iqson-config');
            $this->publishes([__DIR__ . '/../resources/views' => resource_path('views/vendor/iqson')], 'iqson-views');
            $this->publishes([__DIR__ . '/../resources/lang' => $this->app->langPath('vendor/iqson')], 'iqson-lang');
        }
    }
}
