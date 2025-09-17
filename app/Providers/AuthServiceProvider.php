<?php

namespace App\Providers;

use App\Models\DailyWorkoutProgressTracking;
use App\Models\Member;
use App\Models\MembershipDetail;
use App\Models\MembershipInfo;
use App\Models\User;
use App\Policies\DailyWorkoutProgressTrackingPolicy;
use App\Policies\MemberPolicy;
use App\Policies\MembershipDetailPolicy;
use App\Policies\MembershipInfoPolicy;
use App\Policies\UserPolicy;
// use Illuminate\Support\ServiceProvider;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Member::class => MemberPolicy::class,
        MembershipDetail::class => MembershipDetailPolicy::class,
        MembershipInfo::class => MembershipInfoPolicy::class,
        User::class => UserPolicy::class,
        DailyWorkoutProgressTracking::class => DailyWorkoutProgressTrackingPolicy::class,
        \Spatie\Permission\Models\Role::class => \App\Policies\RolePolicy::class,

    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}