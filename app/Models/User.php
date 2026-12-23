<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Pendaftaran toko yang dilakukan oleh pemilik
    public function storeRegistrations(): HasMany
    {
        return $this->hasMany(StoreRegistration::class, 'user_id');
    }

    // Pendaftaran toko yang diperiksa oleh admin
    public function reviewedRegistrations(): HasMany
    {
        return $this->hasMany(StoreRegistration::class, 'reviewed_by');
    }

    // Toko yang dimiliki oleh pemilik akun
    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'user_id');
    }

    // Riwayat pesanan pelanggan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}