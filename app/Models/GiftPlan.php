<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GiftPlan extends Model
{
    public const STATUSES = ['planned', 'purchased', 'presented'];

    protected $fillable = ['recipient', 'gift_date', 'budget', 'cost', 'status', 'product_id', 'user_occasion_id'];

    protected function casts(): array
    {
        return ['gift_date' => 'date', 'budget' => 'decimal:3', 'cost' => 'decimal:3'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function userOccasion(): BelongsTo
    {
        return $this->belongsTo(UserOccasion::class);
    }
}
