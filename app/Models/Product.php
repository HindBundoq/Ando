<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'slug', 'description', 'price', 'stock', 'image_path'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:3',
            'stock' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function occasions(): BelongsToMany
    {
        return $this->belongsToMany(Occasion::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('moderation_status', 'approved');
    }

    // Visible in discovery: active, in an active category, from a store that can sell.
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('stock', '>', 0)
            ->whereHas('store', fn (Builder $q) => $q->selling())
            ->whereHas('category', fn (Builder $q) => $q->where('is_active', true));
    }

    public function scopeListed(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->whereHas('store', fn (Builder $q) => $q->selling());
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active' && $this->stock > 0
            && $this->store->canSell() && $this->category->is_active;
    }
}
