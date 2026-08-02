<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

/**
 * Policy governing access control authorization for Invoice resources.
 */
class InvoicePolicy
{
    /**
     * Determine whether the user can view any invoices.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the specific invoice.
     *
     * @param User $user The authenticated user instance.
     * @param Invoice $invoice The target invoice model instance.
     * @return bool True if authorized via the associated contact's view permission.
     */
    public function view(User $user, Invoice $invoice): bool
    {
        return $user->can('view', $invoice->contact);
    }

    /**
     * Determine whether the user can create invoices.
     *
     * @param User $user The authenticated user instance.
     * @return bool True if authorized.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the specific invoice.
     *
     * @param User $user The authenticated user instance.
     * @param Invoice $invoice The target invoice model instance.
     * @return bool True if authorized via the associated contact's update permission.
     */
    public function update(User $user, Invoice $invoice): bool
    {
        return $user->can('update', $invoice->contact);
    }

    /**
     * Determine whether the user can delete the specific invoice.
     *
     * @param User $user The authenticated user instance.
     * @param Invoice $invoice The target invoice model instance.
     * @return bool True if authorized via the associated contact's delete permission.
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->can('delete', $invoice->contact);
    }
}
