<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class WishlistItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['product_id'];

    protected function casts(): array
    {
        return ['gifted_at' => 'datetime', 'reserved_until' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(WishlistCollection::class, 'wishlist_collection_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function groupGifts(): HasMany
    {
        return $this->hasMany(GroupGift::class);
    }

    public function activeGroupGift(): HasOne
    {
        return $this->hasOne(GroupGift::class)->where('status', 'funding');
    }

    // Active = still wanted (soft-deleted rows are excluded automatically).
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('gifted_at');
    }

    public function hasReservation(): bool
    {
        return $this->reserved_by !== null && $this->reserved_until?->isFuture() && ! $this->isGifted();
    }

    public function reservedForOther(int $userId): bool
    {
        return $this->hasReservation() && (int) $this->reserved_by !== $userId;
    }

    public function isGifted(): bool
    {
        return $this->gifted_at !== null;
    }
}
