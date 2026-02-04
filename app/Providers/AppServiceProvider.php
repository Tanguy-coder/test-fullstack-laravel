<?php

namespace App\Providers;

use App\Http\Gateway\CategoryRepositoryInterface;
use App\Http\Gateway\TaskRepositoryInterface;
use App\Http\Repositories\CategoryRepository;
use App\Http\Repositories\TaskRepository;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('fr');
    }
}
