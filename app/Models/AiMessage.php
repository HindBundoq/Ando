<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiMessage extends Model
{
    // Messages are never edited, so the table has no updated_at.
    public const UPDATED_AT = null;

    protected $fillable = ['role', 'content', 'product_ids', 'thread_key'];

    protected function casts(): array
    {
        return ['product_ids' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
