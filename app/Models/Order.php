<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_status',
        'payment_method',
        'payment_proof',
        'total',
        'shipping_address',
        'notes',
        'courier',
        'tracking_number',
        'shipped_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'shipped_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
