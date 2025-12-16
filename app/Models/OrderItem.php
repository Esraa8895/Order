<?php

// app/Models/OrderItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_name',
        'price',
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            $item->subtotal = $item->price * $item->quantity;
        });

        static::saved(function ($item) {
            $item->order->updateTotal();
        });

        static::deleted(function ($item) {
            $item->order->updateTotal();
        });
    }
}
