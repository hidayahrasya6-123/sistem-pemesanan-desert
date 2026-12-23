<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'store_id',
        'order_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'notes',
        'payment_method',
        'payment_status',
        'total_price',
        'shipping_cost',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
        ];
    }

    // Relasi pesanan dengan akun pelanggan.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi pesanan dengan toko.
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    // Relasi pesanan dengan detail produk.
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}