<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'sent_by',
        'period',
        'start_date',
        'end_date',
        'total_revenue',
        'total_orders',
        'avg_order_value',
        'revenue_data',
        'payment_method_stats',
        'top_products',
        'notes',
    ];

    protected $casts = [
        'revenue_data' => 'array',
        'payment_method_stats' => 'array',
        'top_products' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
