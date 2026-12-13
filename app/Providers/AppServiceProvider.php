<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        Paginator::useBootstrapFive();

        if ($this->app->runningInConsole() || $this->app->runningUnitTests()) {
            return;
        }

        try {
            if (! Schema::hasTable('users') || ! Schema::hasTable('buku') || ! Schema::hasColumn('buku', 'gambar_data')) {
                Artisan::call('migrate', ['--force' => true]);

                if (Schema::hasTable('users') && User::count() === 0) {
                    Artisan::call('db:seed', ['--force' => true]);
                }
            }
        } catch (Throwable) {
            // Biarkan request berlanjut agar error koneksi DB tetap tercatat di log.
        }
    }
}
