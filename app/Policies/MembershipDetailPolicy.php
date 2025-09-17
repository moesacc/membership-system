<?php

namespace App\Policies;

use App\Models\MembershipDetail;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MembershipDetailPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('membership-details.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MembershipDetail $MembershipDetail): bool
    {
       return $user->can('membership-details.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('membership-details.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MembershipDetail $MembershipDetail): bool
    {
        return $user->can('membership-details.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MembershipDetail $MembershipDetail): bool
    {
       return $user->can('membership-details.delete');
    }
}