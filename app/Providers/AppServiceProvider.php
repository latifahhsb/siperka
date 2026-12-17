<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bahasa Indonesia untuk pesan validasi dan format tanggal
        App::setLocale('id');
        Carbon::setLocale('id');
    }
}
