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
        Gate::define('super_admin', function (User $user) {
            return $user->group_id == 3;
        });

        Gate::define('comdt', function (User $user) {
            return $user->group_id == 1;
        });

        Gate::define('dy_comdt', function (User $user) {
            return $user->group_id == 12;
        });

        Gate::define('trg_branch_oic', function (User $user) {
            return $user->group_id == 4;
        });
        Gate::define('bn_comd', function (User $user) {
            return $user->group_id == 6;
        });
        Gate::define('coy_comd', function (User $user) {
            return $user->group_id == 7;
        });
        Gate::define('branch_oic', function (User $user) {
            return $user->group_id == 8;
        });
        Gate::define('trg_nco_clerk', function (User $user) {
            return $user->group_id == 10;
        });
        Gate::define('branch_smi_clerk', function (User $user) {
            return $user->group_id == 11;
        });
        Gate::define('record_observer', function (User $user) {
            return $user->group_id == 13;
        });
        Gate::define('rmo',function(User $user){
           return $user->group_id == 14;
        });
    }
}
