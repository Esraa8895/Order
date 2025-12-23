<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\NotificationService;

class CustomerController extends Controller
{
     protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        return response()->json(
            Customer::paginate(10)
        );
    }

     public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());
         $this->notificationService->notify(
            'user_created',
            $customer,
            ['name' => $customer->name],
            ['mail', 'database']
        );

        return response()->json([
            'message' => 'Customer created successfully',
            'data' => $customer
        ], 201);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return response()->json([
            'message' => 'Customer updated successfully',
            'data' => $customer
        ]);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        $this->notificationService->notify(
            'operation_failed',
            $customer,
            ['reason' => 'Customer account deleted'],
            ['database']
        );
        return response()->json([
            'message' => 'Customer deleted successfully'
        ]);
    }
}
