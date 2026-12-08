<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('do-partner-actions', function (User $user) {
            return User::isPartner();
        });

        Gate::define('do-employee-actions', function (User $user) {
            return User::isEmployee();
        });

        Gate::define('do-supervisor-actions', function (User $user) {
            return User::isSupervisor();
        });

        Gate::define('viewLogViewer', function (?User $user) {
            return app()->environment('local') || in_array($user->email, [
                'admin@oteelabs.org',
            ]);
        });
    }
}
