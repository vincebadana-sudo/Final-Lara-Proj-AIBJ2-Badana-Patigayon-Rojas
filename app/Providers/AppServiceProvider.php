<?php

namespace App\Providers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('manage-users', fn (User $user) => $user->role === 'admin');
        Gate::define('delete-records', fn (User $user) => $user->role === 'admin');
        \Illuminate\Support\Facades\Gate::define('access-system', fn ($user) =>
    in_array($user->role, ['admin', 'staff'])
        ? \Illuminate\Auth\Access\Response::allow()
        : \Illuminate\Auth\Access\Response::deny('Your account is waiting for Admin approval.'));
    }
}
