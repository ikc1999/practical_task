<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Represents a file attachment associated with a Contact.
 */
class Attachment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    /**
     * Get the contact associated with this attachment.
     *
     * @return BelongsTo
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the user who uploaded this attachment.
     *
     * @return BelongsTo
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
