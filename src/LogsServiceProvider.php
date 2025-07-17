<?php

namespace Devinosh\Logs;

use Devinosh\Logs\Libs\LogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;



class LogsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__ . '/database/migrations');

        $this->loadTranslationsFrom(__DIR__ . '/Lang/' , 'Logs');

    }

    /**
     * Register the application services.
     */
    public function register()
    {
        //configs
        $this->mergeConfigFrom(
            __DIR__ . '/config/logs.php' , 'logs'
        );

        $this->publishes([
            __DIR__ . '/config/logs.php' => config_path('logs.php') ,
        ] , 'logs');

        // publish lang
        $this->publishes([
            __DIR__ . '/Lang/' => base_path('lang/vendor/logs') ,
        ]);

        // publish migrations
        $this->publishes([
            __DIR__ . '/database/migrations/' => database_path('/migrations') ,
        ],'logs');
    }
}
