<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\User;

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
        View::composer('tickets.tasks', function ($view) {
            $view->with('users', User::all());
        });
        View::composer('tickets.form', function ($view) {
            $view->with('users', User::all());
        });
    }
}
