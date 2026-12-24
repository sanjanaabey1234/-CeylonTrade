<?php

namespace App\Providers;

use App\Support\Demo;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Every prototype view gets the sample data set as $demo.
        View::composer('*', function ($view) {
            $view->with('demo', Demo::all());
        });
    }
}
