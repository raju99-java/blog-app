<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use App\Models\Post;
use Illuminate\Support\Facades\Schema;

class BlogServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (! Schema::hasTable('posts')) {
                return;
            }
            $recentPosts = Cache::remember('recent.posts', now()->addMinutes(10), function () {
                return Post::select('id','title','created_at')->latest()->take(5)->get();
            });
            $view->with('recentPosts', $recentPosts);
        });
    }
}
