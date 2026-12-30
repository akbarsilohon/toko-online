<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider {
    public function register(): void {
        //
    }

    public function boot(): void {
        Gate::define('isAdmin', function( User $user ){
            return $user->role === 'admin';
        });

        Gate::define('isManager', function( User $user ){
            return $user->role === 'manager';
        });

        Gate::define('isUser', function( User $user ){
            return $user->role === 'user';
        });
    }
}
