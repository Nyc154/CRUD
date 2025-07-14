<?php

namespace App\Providers;

use App\Models\User;
// A linha mais importante é esta!
// Deve ser 'Illuminate\Support\Facades\Gate' e não 'Illuminate\Contracts\Auth\Access\Gate'
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Usando o Facade do Gate para definir a nossa regra de autorização.
        Gate::define('is-admin', function (User $user) {
            return $user->role == 'admin';
        });
    }
}
