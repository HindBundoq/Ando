<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiMessage extends Model
{
    // Messages are never edited, so the table has no updated_at.
    public const UPDATED_AT = null;

    protected $fillable = ['role', 'content'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
