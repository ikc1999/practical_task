<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

/**
 * Policy governing access control authorization for Task resources.
 */
class TaskPolicy
{
    /**
     * Determine whether the user can view any tasks.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the specific task.
     *
     * @param User $user The authenticated user instance.
     * @param Task $task The target task model instance.
     * @return bool True if authorized via the associated contact's view permission.
     */
    public function view(User $user, Task $task): bool
    {
        // Inherits from Contact
        return $user->can('view', $task->contact);
    }

    /**
     * Determine whether the user can create tasks.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the specific task.
     *
     * @param User $user The authenticated user instance.
     * @param Task $task The target task model instance.
     * @return bool True if authorized via the associated contact's update permission.
     */
    public function update(User $user, Task $task): bool
    {
        return $user->can('update', $task->contact);
    }

    /**
     * Determine whether the user can delete the specific task.
     *
     * @param User $user The authenticated user instance.
     * @param Task $task The target task model instance.
     * @return bool True if authorized via the associated contact's delete permission.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->can('delete', $task->contact);
    }
}
