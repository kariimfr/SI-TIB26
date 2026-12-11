<?php

namespace App\Providers;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }


    // Aturannya ada di AppServiceProvider.php 
    public function boot(): void
    {
        // gate::define : hanya akun dengan role admin yang boleh masuk.
        // bool: true atau false.
        Gate::define('manage-master-data', function (Pengguna $pengguna): bool {
            return $pengguna->hasRole('admin');
        });
    }
}
