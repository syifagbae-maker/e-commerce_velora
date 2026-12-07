<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'phone',
        'password',
        'profile_image',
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

    // Role pengguna
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Alamat pelanggan
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    // Keranjang belanja
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    // Wishlist
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    // Pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Ulasan produk
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Notifikasi
    public function notifications(): HasMany
    {
        return $this->hasMany(StoreNotification::class);
    }

    // Riwayat stok
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    // Riwayat status pesanan
    public function orderStatusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    // Pengajuan retur
    public function returnRequests(): HasMany
    {
        return $this->hasMany(ReturnRequest::class);
    }

    // Aktivitas admin
    public function activityLogs(): HasMany
    {
        return $this->hasMany(AdminActivityLog::class);
    }
}
