<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Support\Ui;
use Illuminate\Foundation\AliasLoader;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Older shared-hosting MySQL/MariaDB versions limit index length with utf8mb4.
        Schema::defaultStringLength(191);

        Paginator::defaultView('partials.pagination');
        AliasLoader::getInstance()->alias('Ui', Ui::class);

        // Site settings are cached per request inside SiteSetting::current(), so this is one query.
        View::composer('*', function ($view) {
            $view->with('siteSettings', SiteSetting::current());
        });

        // Bookmarked question ids for the current user, loaded once per request for question cards.
        View::composer(['partials.question-item', 'mcq.session'], function ($view) {
            static $ids = null;
            $ids ??= auth()->check()
                ? DB::table('bookmarks')->where('user_id', auth()->id())->pluck('question_id')->flip()->all()
                : [];
            $view->with('bookmarkIds', $ids);
        });
    }
}
