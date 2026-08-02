<?php

namespace App\Policies;

use App\Models\Estimate;
use App\Models\User;

/**
 * Policy governing access control authorization for Estimate resources.
 */
class EstimatePolicy
{
    /**
     * Determine whether the user can view any estimates.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the specific estimate.
     *
     * @param User $user The authenticated user instance.
     * @param Estimate $estimate The target estimate model instance.
     * @return bool True if authorized via the associated contact's view permission.
     */
    public function view(User $user, Estimate $estimate): bool
    {
        return $user->can('view', $estimate->contact);
    }

    /**
     * Determine whether the user can create estimates.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the specific estimate.
     *
     * @param User $user The authenticated user instance.
     * @param Estimate $estimate The target estimate model instance.
     * @return bool True if authorized via the associated contact's update permission.
     */
    public function update(User $user, Estimate $estimate): bool
    {
        return $user->can('update', $estimate->contact);
    }

    /**
     * Determine whether the user can delete the specific estimate.
     *
     * @param User $user The authenticated user instance.
     * @param Estimate $estimate The target estimate model instance.
     * @return bool True if authorized via the associated contact's delete permission.
     */
    public function delete(User $user, Estimate $estimate): bool
    {
        return $user->can('delete', $estimate->contact);
    }
}
