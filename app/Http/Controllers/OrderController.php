<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Customer;

class OrderController extends Controller
{
      public function index($customerId)
{
    $customer = Customer::findOrFail($customerId);

    return response()->json(
        $customer->orders()->with('items')->get()
    );
}


    public function store(StoreOrderRequest $request)
    {
        DB::transaction(function () use ($request) {
            $order = Order::create([
                'customer_id' => $request->customer_id,
                'status' => 'pending',
            ]);

            foreach ($request->items as $item) {
                $order->items()->create([
                    'product_name' => $item['product_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        return response()->json([
            'message' => 'Order created successfully'
        ], 201);
    }


public function update(UpdateOrderStatusRequest $request, Order $order)
{
    $order->update([
        'status' => $request->status
    ]);

    return response()->json([
        'message' => 'Order status updated successfully',
        'data' => $order
    ]);

}

public function destroy(Order $order)
{
    $order->delete();

    return response()->json([
        'message' => 'Order deleted successfully'
    ]);
}

}

