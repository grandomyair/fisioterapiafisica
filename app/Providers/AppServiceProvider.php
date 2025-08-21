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
        // Definir el permiso 'view-student-dashboard'
        Gate::define('view-student-dashboard', function (User $user) {
            // El usuario puede ver el dashboard de estudiante si tiene el rol de 'student', 'admin' o 'superadmin'.
            return $user->hasRole('student') || $user->hasRole('admin') || $user->hasRole('superadmin');
        });
    }
}