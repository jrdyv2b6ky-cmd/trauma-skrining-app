<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Railway (dan platform sejenis) men-terminate HTTPS di edge/proxy,
        // sehingga aplikasi Laravel di baliknya tidak otomatis tahu bahwa
        // request datang lewat HTTPS. Tanpa baris ini, asset()/@vite()/url()
        // akan menghasilkan URL http:// yang diblokir browser (mixed content)
        // saat halaman diakses lewat https://.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}