<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Audit log model for natural language queries processed by AI.
 */
class AiQuery extends Model
{
    protected $guarded = [];

    /**
     * Get the user who executed the AI query.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
