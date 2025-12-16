<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;

class OrderItemController extends Controller
{
    public function store(StoreOrderItemRequest $request)
    {
        DB::transaction(function () use ($request) {
            OrderItem::create($request->validated());
        });

        return response()->json([
            'message' => 'Order item added successfully'
        ], 201);
    }

    public function update(UpdateOrderItemRequest $request, OrderItem $orderItem)
    {
        DB::transaction(function () use ($request, $orderItem) {
            $orderItem->update($request->validated());
        });

        return response()->json([
            'message' => 'Order item updated successfully'
        ]);
    }

    public function destroy(OrderItem $orderItem)
    {
        DB::transaction(function () use ($orderItem) {
            $orderItem->delete();
        });

        return response()->json([
            'message' => 'Order item deleted successfully'
        ]);
    }
}
