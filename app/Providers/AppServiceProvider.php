<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Incident;
use App\Models\Pentest;
use App\Models\User;
use App\Models\Vulnerability;
use App\Observers\IncidentObserver;
use App\Policies\ApplicationPolicy;
use App\Policies\PentestPolicy;
use App\Policies\IncidentPolicy;
use App\Policies\UserPolicy;
use App\Policies\VulnerabilityPolicy;
use App\Services\AuditService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AuditService::class, fn() => new AuditService());
         Gate::policy(Pentest::class, PentestPolicy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Incident::observe(IncidentObserver::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(Pentest::class, PentestPolicy::class);
        Gate::policy(Vulnerability::class, VulnerabilityPolicy::class);
        Gate::policy(Incident::class, IncidentPolicy::class);
    }
}
