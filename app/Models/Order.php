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
            $order->order_number = 'ORD-'.strtoupper(uniqid());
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

    /**
     * Derive the order status from its items: completed when every item is done,
     * otherwise the least progressed active item status.
     */
    public function syncOrderStatus(): void
    {
        $statuses = $this->orderItems()->pluck('status');

        if ($statuses->isEmpty()) {
            return;
        }

        $progress = ['pending' => 0, 'accepted' => 1, 'processing' => 2, 'completed' => 3];

        $orderStatus = $statuses->sortBy(fn (string $status) => $progress[$status] ?? 0)->first();

        $this->update(['order_status' => $orderStatus]);
    }

    public function getGroupedItemsByMerchantAttribute()
    {
        return $this->orderItems->groupBy('merchant_id');
    }
}
