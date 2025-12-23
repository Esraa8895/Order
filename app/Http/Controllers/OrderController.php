<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Customer;
use App\Services\NotificationService;

class OrderController extends Controller
{
     protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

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
        $customer = Customer::findOrFail($request->customer_id);
            $this->notificationService->notify(
                'order_status_changed',
                $customer,
                ['order_id' => $order->id, 'status' => $order->status],
                ['mail', 'database']
            );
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
  $this->notificationService->notify(
            'operation_failed',
            $order->customer,
            ['reason' => "Order #{$order->id} deleted"],
            ['database']
        );
    return response()->json([
        'message' => 'Order deleted successfully'
    ]);
}

}

