<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'logo_path', 'description', 'phone', 'governorate', 'address', 'document_path'];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_ends_at !== null && $this->subscription_ends_at->isFuture();
    }

    // Approval and subscription stay independent; selling needs both.
    public function canSell(): bool
    {
        return $this->isApproved() && $this->hasActiveSubscription();
    }

    public function isOnTrial(): bool
    {
        return ! $this->payments()->where('type', 'subscription')->where('status', 'paid')->exists();
    }

    public function scopeSelling(Builder $query): Builder
    {
        return $query->where('status', 'approved')->where('subscription_ends_at', '>', now());
    }
}
