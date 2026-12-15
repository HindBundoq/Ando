<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'username' => Str::lower(Str::random(3)).fake()->unique()->numberBetween(1000, 999999),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    // Personal account that can receive gifts.
    public function withDelivery(): static
    {
        return $this->state(fn () => [
            'phone' => '+962 79 555 '.fake()->numerify('####'),
            'governorate' => 'Amman',
            'address' => 'Khalda, Wasfi Al-Tal St, Building 12',
        ]);
    }

    public function vendor(): static
    {
        return $this->afterMaking(fn ($user) => $user->role = 'vendor');
    }

    public function admin(): static
    {
        return $this->afterMaking(fn ($user) => $user->role = 'admin');
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
