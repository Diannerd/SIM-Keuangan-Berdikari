<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Tagihan;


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
        View::composer('partials.topbar', function ($view) {
            // Tagihan jatuh tempo dalam 7 hari & belum lunas
            $notifTagihan = Tagihan::with('siswa')
                ->where('status', 'belum_lunas')
                ->whereDate('jatuh_tempo', '<=', now()->addDays(7))
                ->whereDate('jatuh_tempo', '>=', now()->subDays(30))
                ->latest('jatuh_tempo')
                ->take(5)
                ->get();

            $view->with('notifTagihan', $notifTagihan);
        });
    }
}
