<?php

namespace App\Policies;

use App\Models\MembershipInfo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MembershipInfoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
       return $user->can('membership-infos.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MembershipInfo $membershipInfo): bool
    {
       return $user->can('membership-infos.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('membership-infos.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MembershipInfo $membershipInfo): bool
    {
       return $user->can('membership-infos.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MembershipInfo $membershipInfo): bool
    {
        return $user->can('membership-infos.delete');
    }
}