<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Book;
use App\Models\Siswa;
use App\Models\Peminjaman;
use App\Observers\ActivityObserver;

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
        Schema::defaultStringLength(191);

        Book::observe(ActivityObserver::class);
        Siswa::observe(ActivityObserver::class);
        Peminjaman::observe(ActivityObserver::class);
    }
}