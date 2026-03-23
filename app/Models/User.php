<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Traits\Filterable;
use App\Traits\HasUuid;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    use HasUuid, Filterable;

    protected $fillable = ['name', 'email', 'password', 'role', 'status', 'avatar', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,
            'status'            => UserStatus::class,
        ];
    }

    protected array $filterable = ['role', 'status'];
    protected array $searchable = ['name', 'email', 'phone'];

    // ── Scopes ───────────────────────────────────────────────────
    public function scopeActive($q)   { return $q->where('status', UserStatus::Active); }
    public function scopeAdmins($q)   { return $q->where('role', UserRole::Admin); }

    // ── Accessors ────────────────────────────────────────────────
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) return asset('storage/' . $this->avatar);
        $hash = md5(strtolower(trim($this->email)));
        return "https://www.gravatar.com/avatar/{$hash}?d=mp&s=200";
    }

    // ── Helpers ──────────────────────────────────────────────────
    public function isAdmin(): bool   { return $this->role === UserRole::Admin; }
    public function isActive(): bool  { return $this->status === UserStatus::Active; }

    public function hasPermission(string $permission): bool
    {
        return $this->role?->can($permission) ?? false;
    }
}
