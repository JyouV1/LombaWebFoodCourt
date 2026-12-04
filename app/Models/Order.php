<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'foodcourt_id',
        'customer_name',
        'table_number',
        'phone_number',
        'total_amount',
        'payment_status',
        'order_status',
        'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
        });
    }

    public function foodcourt()
    {
        return $this->belongsTo(Foodcourt::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getGroupedItemsByMerchantAttribute()
    {
        return $this->orderItems->groupBy('merchant_id');
    }
}
