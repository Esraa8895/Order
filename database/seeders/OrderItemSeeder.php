<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $order = Order::first();

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Burger',
            'price' => 20,
            'quantity' => 2,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Pizza',
            'price' => 35,
            'quantity' => 1,
        ]);
    }
    }
