<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaundryOrder extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_id',
        'service_type',
        'total_weight_or_qty',
        'order_date',
        'estimated_completion_date',
        'pickup_type',
        'notes',
        'status',
        'subtotal',
        'tax',
        'discount',
        'total_amount',
        'pickup_address',
        'delivery_status',
    ];

    protected $casts = [
        'order_date' => 'date:Y-m-d',
        'estimated_completion_date' => 'date:Y-m-d',
        'total_weight_or_qty' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }
}