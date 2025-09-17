<?php

namespace App\Policies;

use App\Models\DailyWorkoutProgressTracking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DailyWorkoutProgressTrackingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('daily-workout-progress-trackings.index');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DailyWorkoutProgressTracking $dailyWorkoutProgressTracking): bool
    {
         return $user->can('daily-workout-progress-trackings.index');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('daily-workout-progress-trackings.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DailyWorkoutProgressTracking $dailyWorkoutProgressTracking): bool
    {
        return $user->can('daily-workout-progress-trackings.edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DailyWorkoutProgressTracking $dailyWorkoutProgressTracking): bool
    {
        return false;
    }

}