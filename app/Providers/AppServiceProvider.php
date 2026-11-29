<?php

namespace App\Providers;

use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());
        Carbon::setLocale(config('app.locale', 'id'));
        Paginator::defaultView('partials.pagination');

        Gate::define('admin', function (Pengguna $pengguna): bool {
            return $pengguna->adalahAdmin();
        });
    }
}
