<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Service provider tiap modul didaftarkan otomatis bila ada di branch tersebut. */
    public function register(): void
    {
        foreach (['Modul1ServiceProvider', 'Modul2ServiceProvider', 'Modul3ServiceProvider'] as $provider) {
            if (class_exists($kelas = __NAMESPACE__.'\\'.$provider)) {
                $this->app->register($kelas);
            }
        }
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::useTailwind();
    }
}
