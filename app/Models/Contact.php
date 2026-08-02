<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Represents a Contact record within the CRM system.
 */
class Contact extends Model
{
    protected $guarded = [];

    /**
     * Get the sales manager assigned to this contact.
     *
     * @return BelongsTo
     */
    public function salesManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_manager_id');
    }

    /**
     * Get the lead generator assigned to this contact.
     *
     * @return BelongsTo
     */
    public function leadGenerator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lead_generator_id');
    }

    /**
     * Get tasks associated with this contact.
     *
     * @return HasMany
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Get invoices associated with this contact.
     *
     * @return HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * Get estimates associated with this contact.
     *
     * @return HasMany
     */
    public function estimates(): HasMany
    {
        return $this->hasMany(Estimate::class);
    }

    /**
     * Get activities logged for this contact.
     *
     * @return HasMany
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * Get file attachments associated with this contact.
     *
     * @return HasMany
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}
