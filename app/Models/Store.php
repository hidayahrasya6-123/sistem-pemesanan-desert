<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;

    protected $table = 'stores';

    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'description',
        'owner_name',
        'phone',
        'address',
        'shipping_fee',
        'logo',
        'banner',
        'status',
        'bank_name',
        'bank_account_name',
        'bank_account_number',
        'qris_image',
    ];

    // Relasi ke User (Pemilik Toko)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
