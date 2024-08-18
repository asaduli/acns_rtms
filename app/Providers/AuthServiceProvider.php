<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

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
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        /* Start User Roles */
        Gate::define('observer', function (User $user) {
            return $user->group_id == 1;
        });

        Gate::define('super_admin', function (User $user) {
            return $user->group_id == 2;
        });

        Gate::define('ci', function (User $user) {
            return $user->group_id ==3 ;
        });

        Gate::define('si', function (User $user) {
            return $user->group_id == 4;
        });

        Gate::define('bty_comd', function (User $user) {
            return $user->group_id == 5;
        });

        Gate::define('rect_oic', function (User $user) {
            return $user->group_id == 6;
        });

        Gate::define('br_oic', function (User $user) {
            return $user->group_id == 7;
        });

        Gate::define('batch_nco', function (User $user) {
            return $user->group_id == 8;
        });
    }
}
