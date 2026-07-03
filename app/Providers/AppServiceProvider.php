<?php

namespace App\Providers;

use App\Repositories\BodyRepository;
use App\Repositories\CommonRepository;
use App\Repositories\FileRepository;
use App\Repositories\FooterRepository;
use App\Repositories\HeaderRepository;
use App\Repositories\Interfaces\BodyRepositoryInterface;
use App\Repositories\Interfaces\CommonRepositoryInterface;
use App\Repositories\Interfaces\FileRepositoryInterface;
use App\Repositories\Interfaces\FooterRepositoryInterface;
use App\Repositories\Interfaces\HeaderRepositoryInterface;
use App\Repositories\Interfaces\LayoutRepositoryInterface;
use App\Repositories\Interfaces\SidebarRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\LayoutRepository;
use App\Repositories\SidebarRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CommonRepositoryInterface::class, CommonRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(LayoutRepositoryInterface::class, LayoutRepository::class);
        $this->app->bind(FileRepositoryInterface::class, FileRepository::class);
        $this->app->bind(HeaderRepositoryInterface::class, HeaderRepository::class);
        $this->app->bind(BodyRepositoryInterface::class, BodyRepository::class);
        $this->app->bind(FooterRepositoryInterface::class, FooterRepository::class);
        $this->app->bind(SidebarRepositoryInterface::class, SidebarRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
