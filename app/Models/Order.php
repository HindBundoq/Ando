<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const VENDOR_STATUSES = ['preparing', 'ready'];

    public const ADMIN_STATUSES = ['out_for_delivery', 'delivered'];

    // Statuses from which the order can still be cancelled and refunded.
    public const CANCELLABLE = ['paid', 'preparing', 'ready'];

    protected $fillable = [
        'recipient_id', 'product_id', 'wishlist_item_id', 'product_price', 'delivery_fee',
        'gift_message', 'delivery_phone', 'delivery_governorate', 'delivery_address',
    ];

    // Delivery details are for admins only and never serialized by default.
    protected $hidden = ['delivery_phone', 'delivery_governorate', 'delivery_address'];

    protected function casts(): array
    {
        return [
            'product_price' => 'decimal:3',
            'delivery_fee' => 'decimal:3',
            'paid_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function groupGift(): BelongsTo
    {
        return $this->belongsTo(GroupGift::class);
    }

    public function wishlistItem(): BelongsTo
    {
        return $this->belongsTo(WishlistItem::class)->withTrashed();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function totalFils(): int
    {
        return Money::toFils($this->product_price) + Money::toFils($this->delivery_fee);
    }

    public function number(): string
    {
        return 'WL-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, self::CANCELLABLE, true);
    }
}
