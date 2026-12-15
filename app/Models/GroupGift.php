<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GroupGift extends Model
{
    use HasFactory;

    protected $fillable = ['wishlist_item_id', 'product_price', 'delivery_fee', 'deadline_at'];

    protected function casts(): array
    {
        return [
            'product_price' => 'decimal:3',
            'delivery_fee' => 'decimal:3',
            'deadline_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function wishlistItem(): BelongsTo
    {
        return $this->belongsTo(WishlistItem::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Payment::class)->where('type', 'contribution');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function isFunding(): bool
    {
        return $this->status === 'funding';
    }

    // Money values are kept as integer fils internally to avoid float drift.
    public function targetFils(): int
    {
        return Money::toFils($this->product_price) + Money::toFils($this->delivery_fee);
    }

    public function collectedFils(): int
    {
        return Money::toFils($this->contributions()->where('status', 'paid')->sum('amount'));
    }

    public function heldFils(): int
    {
        return Money::toFils($this->contributions()
            ->where('status', 'pending')->where('expires_at', '>', now())->sum('amount'));
    }

    public function remainingFils(): int
    {
        return max(0, $this->targetFils() - $this->collectedFils() - $this->heldFils());
    }

    public function progressPercent(): int
    {
        $target = $this->targetFils();

        return $target === 0 ? 0 : (int) floor($this->collectedFils() * 100 / $target);
    }
}
