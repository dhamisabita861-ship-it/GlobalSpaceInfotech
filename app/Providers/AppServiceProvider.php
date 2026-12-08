<?php

namespace App\Providers;

use App\Session\FileSessionHandler;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        /*
         * Laravel 9's file session handler is missing the create_sid() and
         * validateId() methods that PHP 8.6 warns will be required in PHP 9.0.
         * Register our compatible handler so the app can run on PHP 8.6.
         */
        Session::extend('file', function ($app) {
            $config = $app['config'];

            return new FileSessionHandler(
                $app['files'],
                $config->get('session.files'),
                $config->get('session.lifetime')
            );
        });

        Paginator::useBootstrapFive();
    }
}
