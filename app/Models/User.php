<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username', 'email', 'password', 'ho_ten',
        'avatar', 'role_id', 'trang_thai',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'trang_thai' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    // ── Relationships ──────────────────────────────────────

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function sinhVien(): HasOne
    {
        return $this->hasOne(SinhVien::class, 'user_id');
    }

    public function coVan(): HasOne
    {
        return $this->hasOne(CoVanHocTap::class, 'user_id');
    }

    public function canBoCtsv(): HasOne
    {
        return $this->hasOne(CanBoCtsv::class, 'user_id');
    }

    // ── Helpers ────────────────────────────────────────────

    /** Kiểm tra role theo mã */
    public function hasRole(string $maRole): bool
    {
        return $this->role?->ma_role === $maRole;
    }

    /** Kiểm tra quyền: role_permissions hoặc user_permissions */
    public function hasPermission(string $maPermission): bool
    {
        // Admin có tất cả quyền
        if ($this->hasRole('ADMIN')) {
            return true;
        }

        return $this->role
            ->permissions()
            ->where('ma_permission', $maPermission)
            ->exists();
    }

    public function getAvatarUrlAttribute(): string
    {
        return $this->avatar
            ? asset('storage/'.$this->avatar)
            : 'https://ui-avatars.com/api/?name='.urlencode($this->ho_ten).'&background=4f46e5&color=fff';
    }
}
