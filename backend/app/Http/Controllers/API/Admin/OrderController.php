<?php

namespace App\Http\Controllers\API\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // Filter by status
        if ($request->input('status')) {
            $query->where('status', $request->status);
        }

        // Search by order ID or customer name
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Sort orders
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $orders = $query->paginate(10);

        return OrderResource::collection($orders);
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return new OrderResource($order);
    }

    /**
     * Update the order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        \Log::info('Update status request received', [
            'order_id' => $order->id,
            'current_status' => $order->status,
            'requested_status' => $request->status
        ]);

        $request->validate([
            'status' => ['required', Rule::in(OrderStatus::values())],
        ]);

        if (!$order->canUpdateStatus($request->status)) {
            return response()->json([
                'message' => 'Cannot update order status from ' . $order->status . ' to ' . $request->status
            ], 422);
        }

        switch ($request->status) {
            case OrderStatus::PROCESSING->value:
                $order->markAsProcessing();
                break;
            case OrderStatus::SHIPPED->value:
                $order->markAsShipped();
                break;
            case OrderStatus::DELIVERED->value:
                $order->markAsDelivered();
                break;
            case OrderStatus::COMPLETED->value:
                $order->markAsCompleted();
                break;
            case OrderStatus::CANCELLED->value:
                $order->markAsCancelled();
                break;
            default:
                $order->markAsPending();
        }

        $order->load(['user', 'items.product']);

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => new OrderResource($order)
        ]);
    }

    /**
     * Get order statistics.
     */
    public function statistics()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', OrderStatus::PENDING->value)->count();
        $processingOrders = Order::where('status', OrderStatus::PROCESSING->value)->count();
        $completedOrders = Order::where('status', OrderStatus::COMPLETED->value)->count();
        $revenue = Order::where('status', OrderStatus::COMPLETED->value)->sum('total_price');

        return response()->json([
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'completed_orders' => $completedOrders,
            'total_revenue' => (float) $revenue,
        ]);
    }
}
