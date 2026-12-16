<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'username', 'email', 'password',
        'avatar_path', 'bio', 'phone', 'governorate', 'address',
        'wishlist_visibility', 'occasion_reminders',
    ];

    // Mirrors the column defaults so a freshly created user behaves the same before it is reloaded.
    protected $attributes = [
        'role' => 'user',
        'wishlist_visibility' => 'public',
        'occasion_reminders' => true,
        'is_active' => true,
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'occasion_reminders' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Personal accounts can start using toGift without email verification.
    // Keep verification available to store applicants and privileged accounts.
    public function sendEmailVerificationNotification(): void
    {
        if (! $this->isPersonal() || $this->store()->exists()) {
            parent::sendEmailVerificationNotification();
        }
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function isPersonal(): bool
    {
        return $this->role === 'user';
    }

    public function canReceiveGifts(): bool
    {
        return $this->isPersonal() && $this->is_active
            && filled($this->phone) && filled($this->governorate) && filled($this->address);
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }

    public function isFollowedBy(?User $user): bool
    {
        return $user !== null && $this->followers()->whereKey($user->id)->exists();
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class, 'owner_id');
    }

    public function userOccasions(): HasMany
    {
        return $this->hasMany(UserOccasion::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function sentOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'sender_id');
    }

    public function receivedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'recipient_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function aiMessages(): HasMany
    {
        return $this->hasMany(AiMessage::class);
    }
}
