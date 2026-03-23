<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => 'password',
            'remember_token'    => Str::random(10),
            'role'              => UserRole::User,
            'status'            => UserStatus::Active,
            'phone'             => fake()->phoneNumber(),
        ];
    }

    public function unverified(): static { return $this->state(fn () => ['email_verified_at' => null]); }
    public function admin(): static     { return $this->state(fn () => ['role' => UserRole::Admin]); }
    public function manager(): static   { return $this->state(fn () => ['role' => UserRole::Manager]); }
    public function inactive(): static  { return $this->state(fn () => ['status' => UserStatus::Inactive]); }
    public function banned(): static    { return $this->state(fn () => ['status' => UserStatus::Banned]); }
}
