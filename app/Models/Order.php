<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }

    // Pesanan dimiliki oleh satu customer
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Satu pesanan dapat memiliki beberapa booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Satu pesanan memiliki satu pembayaran
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
