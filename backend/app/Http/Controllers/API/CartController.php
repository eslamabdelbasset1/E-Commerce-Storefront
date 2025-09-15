<?php

namespace App\Http\Controllers\API;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->where('status', 'cart')
            ->first();

        if (!$cart) {
            $cart = Order::create([
                'user_id' => $request->user()->id,
                'total_price' => 0,
                'status' => 'cart',
                'shipping_address' => '',
                'shipping_phone' => '',
            ]);
        }

        return new OrderResource($cart);
    }

    public function store(AddToCartRequest $request)
    {
        $user = $request->user();
        $product = Product::findOrFail($request->product_id);

        // Get or create cart
        $cart = Order::firstOrCreate(
            ['user_id' => $user->id, 'status' => 'cart'],
            ['total_price' => 0, 'shipping_address' => '', 'shipping_phone' => '']
        );

        // Check if product already in cart
        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            // Update quantity
            $existingItem->quantity += $request->quantity;
            $existingItem->save();
        } else {
            // Add new item
            OrderItem::create([
                'order_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        // Update cart total
        $this->updateCartTotal($cart);

        return new OrderResource($cart->load('items.product'));
    }

    public function update(Request $request, OrderItem $orderItem)
    {
        // Check if the order item belongs to the user's cart
        if ($orderItem->order->user_id !== $request->user()->id || $orderItem->order->status !== 'cart') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $orderItem->quantity = $request->quantity;
        $orderItem->save();

        // Update cart total
        $this->updateCartTotal($orderItem->order);

        return new OrderResource($orderItem->order->load('items.product'));
    }

    public function destroy(Request $request, OrderItem $orderItem)
    {
        // Check if the order item belongs to the user's cart
        if ($orderItem->order->user_id !== $request->user()->id || $orderItem->order->status !== 'cart') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $orderItem->delete();

        // Update cart total
        $this->updateCartTotal($orderItem->order);

        return new OrderResource($orderItem->order->load('items.product'));
    }

    public function checkout(CheckoutRequest $request)
    {
        $user = $request->user();

        $cart = Order::with('items.product')
            ->where('user_id', $user->id)
            ->where('status', 'cart')
            ->firstOrFail();

        // Check inventory
        foreach ($cart->items as $item) {
            if ($item->product->inventory_count < $item->quantity) {
                return response()->json([
                    'message' => 'Insufficient inventory for product: ' . $item->product->name,
                    'product_id' => $item->product->id
                ], 422);
            }
        }

        // Update inventory and change order status
        DB::transaction(function () use ($cart, $request) {
            foreach ($cart->items as $item) {
                $item->product->decrement('inventory_count', $item->quantity);
            }

            $cart->update([
                'status' => OrderStatus::PENDING->value,
                'shipping_address' => $request->shipping_address,
                'shipping_phone' => $request->shipping_phone,
                'total_price' => $cart->items->sum(function ($item) {
                    return $item->quantity * $item->price;
                })
            ]);
        });

        return new OrderResource($cart->load('items.product'));
    }

    private function updateCartTotal(Order $cart)
    {
        if ($cart->items()->count() == 0) {
            $cart->total_price = 0;
            $cart->save();
            return;
        }

        $total =  OrderItem::where('order_id', $cart->id)->selectRaw('SUM(quantity * price) as total')->value('total');
        $cart->total_price = $total;
        $cart->save();

    }
}
