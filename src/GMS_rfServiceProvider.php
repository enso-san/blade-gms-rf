<?php

namespace EnsoSan\GMS_rf;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Container\Container;
use BladeUI\Icons\Factory;

final class GMS_rfServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/blade-gms-rf.php', 'blade-gms-rf');

        $this->callAfterResolving(Factory::class, function (Factory $factory, Container $container) {
            $config = $container->make('config')->get('blade-gms-rf', []);

            $factory->add('GMS_rf', array_merge(['path' => __DIR__.'/../resources/svg'], $config));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/svg' => public_path('vendor/blade-gms-rf'),
            ], 'blade-gms-rf');

            $this->publishes([
                __DIR__.'/../config/blade-gms-rf.php' => $this->app->configPath('blade-gms-rf.php'),
            ], 'blade-gms-rf-config');
        }
    }
}
