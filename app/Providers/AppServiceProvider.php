<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\News;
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
        View::composer('*', function ($view) {
            $view->with('categories', Category::all());
            $breaking = News::where('is_breaking', true) // atau pakai latest() jika Opsi 2
                ->latest()
                ->take(5)
                ->get();

            // Jika tidak ada berita breaking, fallback ke berita terbaru biasa
            if ($breaking->isEmpty()) {
                $breaking = News::latest()->take(5)->get();
            }

            $view->with('breakingNews', $breaking);
        });
    }
}
