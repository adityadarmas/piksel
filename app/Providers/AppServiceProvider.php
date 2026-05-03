<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.custom');

        $timezone = config('app.timezone', 'Asia/Jakarta');
        date_default_timezone_set($timezone);
        Carbon::setLocale('id');
    }
}
