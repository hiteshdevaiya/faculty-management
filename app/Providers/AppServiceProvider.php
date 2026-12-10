<?php

namespace App\Providers;

use App\Contracts\FacultyDirectoryRepository;
use App\Contracts\FacultyProfileRepository;
use App\Models\AcademicArea;
use App\Models\FacultyProfile;
use App\Policies\AcademicAreaPolicy;
use App\Policies\FacultyProfilePolicy;
use App\Repositories\Eloquent\EloquentFacultyDirectoryRepository;
use App\Repositories\Eloquent\EloquentFacultyProfileRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(FacultyDirectoryRepository::class, EloquentFacultyDirectoryRepository::class);
        $this->app->bind(FacultyProfileRepository::class, EloquentFacultyProfileRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(FacultyProfile::class, FacultyProfilePolicy::class);
        Gate::policy(AcademicArea::class, AcademicAreaPolicy::class);
    }
}
