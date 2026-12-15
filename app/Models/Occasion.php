<?php

namespace App\Models;

use App\Support\OccasionDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Occasion extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'image_path', 'is_personal', 'is_recurring', 'date', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_personal' => 'boolean',
            'is_recurring' => 'boolean',
            'is_active' => 'boolean',
            'date' => 'date',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_personal', false);
    }

    public function scopePersonal(Builder $query): Builder
    {
        return $query->where('is_personal', true);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    // Next date this public occasion happens, or null if a one-time date has passed.
    public function nextDate(?Carbon $from = null): ?Carbon
    {
        return OccasionDate::next($this->date, $this->is_recurring, $from);
    }
}
