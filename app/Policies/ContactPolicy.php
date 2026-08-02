<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Policy governing access control authorization for Contact resources.
 */
class ContactPolicy
{
    /**
     * Determine whether the user can view any contact models.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function viewAny(User $user): bool
    {
        return true; // Filtering is handled at the query level or RLS
    }

    /**
     * Determine whether the user can view the specific contact model.
     *
     * @param User $user The authenticated user instance.
     * @param Contact $contact The target contact model instance.
     * @return bool True if authorized based on user role and assignment.
     */
    public function view(User $user, Contact $contact): bool
    {
        if ($user->hasRole('ADMIN')) {
            return true;
        }
        
        if ($user->hasRole('MANAGER')) {
            return $contact->sales_manager_id === $user->id;
        }
        
        if ($user->hasRole('MEMBER')) {
            return $contact->lead_generator_id === $user->id;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create contact models.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the specific contact model.
     *
     * @param User $user The authenticated user instance.
     * @param Contact $contact The target contact model instance.
     * @return bool True if authorized.
     */
    public function update(User $user, Contact $contact): bool
    {
        return $this->view($user, $contact); // Same rules as view
    }

    /**
     * Determine whether the user can delete the specific contact model.
     *
     * @param User $user The authenticated user instance.
     * @param Contact $contact The target contact model instance.
     * @return bool True if authorized.
     */
    public function delete(User $user, Contact $contact): bool
    {
        return $this->view($user, $contact);
    }
}
