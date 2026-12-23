<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

#[Fillable(['name', 'username', 'password', 'password_hint', 'role', 'unit_id', 'is_active'])]
#[Hidden(['password', 'password_hint', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user is a super admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /**
     * Check if user is a gudang operator.
     */
    public function isGudang(): bool
    {
        return $this->role === 'gudang';
    }

    /**
     * Check if user is a unit ruangan account.
     */
    public function isUnit(): bool
    {
        return $this->role === 'unit';
    }

    /**
     * Decrypt stored password hint or detect default seeded password.
     */
    public function readablePasswordHint(): ?string
    {
        if (! empty($this->password_hint)) {
            try {
                return Crypt::decryptString($this->password_hint);
            } catch (\Throwable) {
                // Fallback to default checks below
            }
        }

        foreach (['unit123', 'gudang123', 'admin123'] as $defaultPw) {
            if (! empty($this->password) && Hash::check($defaultPw, $this->password)) {
                return $defaultPw;
            }
        }

        return null;
    }

    /**
     * The unit ruangan this user belongs to.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    /**
     * Requests handled by this user.
     */
    public function handledRequests(): HasMany
    {
        return $this->hasMany(Request::class, 'handled_by');
    }

    /**
     * Stock movements created by this user.
     */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'created_by');
    }
}
