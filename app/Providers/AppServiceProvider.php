<?php

namespace App\Providers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Formulir;
use App\Models\Galeri;
use App\Models\Kelurahan;
use App\Models\Layanan;
use App\Models\Pejabat;
use App\Models\Setting;
use App\Models\SlideBanner;
use App\Policies\ContentPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        foreach ([
            Berita::class,
            Layanan::class,
            SlideBanner::class,
            Kelurahan::class,
            Galeri::class,
            Agenda::class,
            DokumenPpid::class,
            Pejabat::class,
            Formulir::class,
        ] as $model) {
            Gate::policy($model, ContentPolicy::class);
        }

        // Share site settings to every public page/layout so the navbar,
        // footer and data-driven sections can read them without extra queries.
        View::composer([
            'layouts.public',
            'components.public.navbar',
            'components.public.footer',
            'components.public.splash-screen',
            'pages.*',
        ], function ($view) {
            $view->with('siteSettings', Setting::allAsArray());
        });

        // Share the latest activity logs to the admin topbar for the
        // notifications dropdown, plus whether there are unseen logs.
        View::composer('components.admin.topbar', function ($view) {
            $recentLogs = \App\Models\ActivityLog::with('author')->latest()->limit(5)->get();
            $hasUnread = $recentLogs->contains(
                fn ($log) => empty(auth()->user()->notifications_read_at)
                    || $log->created_at->gt(auth()->user()->notifications_read_at)
            );

            $view->with('recentLogs', $recentLogs)->with('hasUnread', $hasUnread);
        });
    }
}
