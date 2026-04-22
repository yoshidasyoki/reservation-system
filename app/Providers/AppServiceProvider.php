<?php

namespace App\Providers;

use App\Models\User;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('access-user-or-admin', function (User $user) {
            return in_array($user->role, ['user', 'admin']);
        });
        Gate::define('access-admin-or-master', function (User $user) {
            return in_array($user->role, ['admin', 'master']);
        });
        Gate::define('access-admin-only', function (User $user) {
            return $user->role === 'admin';
        });
        Gate::define('access-master-only', function (User $user) {
            return $user->role === 'master';
        });
    }
}
