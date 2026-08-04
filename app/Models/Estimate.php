<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents an Estimate record tied to a Contact.
 */
class Estimate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'valid_until' => 'date',
    ];

    /**
     * Get the contact associated with this estimate.
     *
     * @return BelongsTo
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the status associated with this estimate.
     *
     * @return BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(EstimateStatus::class, 'estimate_status_id');
    }
}
