<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    // ثبت سفارش از روی سبد خرید یا JSON
//    public function placeOrder(Request $request)
//    {
//        $user = Auth::user();
//        if (!$user) {
//            return response()->json(['message' => 'Unauthenticated'], 401);
//        }
//
//        // دریافت آیتم‌ها
//        $items = $request->items;
//
//        if (empty($items)) {
//            $cartItems = CartItem::where('user_id', $user->id)->get();
//            if ($cartItems->isEmpty()) {
//                return response()->json(['message' => 'Cart is empty. Add products first.'], 400);
//            }
//
//            $items = $cartItems->map(fn($item) => [
//                'product_id' => $item->product_id,
//                'quantity' => $item->quantity,
//                'price' => $item->price,
//            ])->toArray();
//
//            $deleteCart = true;
//        } else {
//            $deleteCart = false;
//        }
//
//        try {
//            $total = 0;
//            $orderItemsData = [];
//
//            foreach ($items as $item) {
//                $product = \App\Models\Product::find($item['product_id']);
//                if (!$product) {
//                    return response()->json(['message' => 'Product not found: ' . $item['product_id']], 404);
//                }
//
//                $quantity = $item['quantity'];
//                $price = $product->price;
//
//                $total += $price * $quantity;
//
//                $orderItemsData[] = [
//                    'product_id' => $product->id,
//                    'quantity' => $quantity,
//                    'price' => $price,
//                ];
//            }
//
//            $order = Order::create([
//                'user_id' => $user->id,
//                'address_id' => $request->address_id ?? null,
//                'total_price' => $total,
//                'status' => 'pending',
//                'payment_status' => 'unpaid',
//            ]);
//
//            foreach ($orderItemsData as $data) {
//                OrderItem::create(array_merge($data, ['order_id' => $order->id]));
//            }
//
//            if ($deleteCart) {
//                CartItem::where('user_id', $user->id)->delete();
//            }
//
//            return response()->json([
//                'message' => 'Order placed successfully',
//                'order' => $order->load('items.product')
//            ], 201);
//
//        } catch (\Exception $e) {
//            return response()->json(['error' => $e->getMessage()], 500);
//        }
//    }
//
//
//    public function checkout(Request $request)
//    {
//        $request->validate([
//            'order_id' => 'required|exists:orders,id'
//        ]);
//
//        $user = auth()->user();
//
//        $order = Order::with('items.product')
//            ->where('id', $request->order_id)
//            ->where('user_id', $user->id)
//            ->firstOrFail();
//
//        if ($order->payment_status === 'paid') {
//            return response()->json([
//                'message' => 'این سفارش قبلاً تسویه شده است'
//            ], 400);
//        }
//
//        DB::transaction(function () use ($order) {
//            foreach ($order->items as $item) {
//                $product = $item->product;
//
//                if ($item->quantity > $product->stock) {
//                    abort(422, "موجودی {$product->name} کافی نیست. موجودی: {$product->stock}");
//                }
//
//                $product->decrement('stock', $item->quantity);
//            }
//
//            $order->update([
//                'payment_status' => 'paid',
//                'status' => 'completed'
//            ]);
//        });
//
//        return response()->json([
//            'message' => 'پرداخت با موفقیت انجام شد',
//            'order' => $order->fresh()->load('items.product')
//        ]);
//    }
    public function placeOrder(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // دریافت آیتم‌ها
        $items = $request->items;

        if (empty($items)) {
            $cartItems = CartItem::where('user_id', $user->id)->get();
            if ($cartItems->isEmpty()) {
                return response()->json(['message' => 'Cart is empty. Add products first.'], 400);
            }

            $items = $cartItems->map(fn($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ])->toArray();

            $deleteCart = true;
        } else {
            $deleteCart = false;
        }

        try {
            $total = 0;
            $orderItemsData = [];

            foreach ($items as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                if (!$product) {
                    return response()->json(['message' => 'Product not found: ' . $item['product_id']], 404);
                }

                $quantity = $item['quantity'];

                // بررسی موجودی قبل از ثبت سفارش
                if ($quantity > $product->stock) {
                    return response()->json([
                        'message' => "موجودی {$product->name} کافی نیست. موجودی: {$product->stock}"
                    ], 422);
                }

                $price = $product->price;
                $total += $price * $quantity;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'address_id' => $request->address_id ?? null,
                'total_price' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            foreach ($orderItemsData as $data) {
                OrderItem::create(array_merge($data, ['order_id' => $order->id]));
            }

            if ($deleteCart) {
                CartItem::where('user_id', $user->id)->delete();
            }

            return response()->json([
                'message' => 'سفارش با موفقیت ثبت شد',
                'order' => $order->load('items.product')
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id'
        ]);

        $user = auth()->user();

        $order = Order::with('items.product')
            ->where('id', $request->order_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return response()->json([
                'message' => 'این سفارش قبلاً تسویه شده است'
            ], 400);
        }

        // بررسی موجودی قبل از transaction
        foreach ($order->items as $item) {
            if ($item->quantity > $item->product->stock) {
                return response()->json([
                    'message' => "موجودی {$item->product->name} کافی نیست. موجودی: {$item->product->stock}"
                ], 422);
            }
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $item->product->decrement('stock', $item->quantity);
            }

            $order->update([
                'payment_status' => 'paid',
                'status' => 'completed'
            ]);
        });

        return response()->json([
            'message' => 'پرداخت با موفقیت انجام شد',
            'order' => $order->fresh()->load('items.product')
        ]);
    }

    // نمایش تمام سفارش‌های کاربر (این متد جایگزین myOrders می‌شود)
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $orders = Order::with('items.product')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json(['orders' => $orders], 200);
    }

    // نمایش جزئیات یک سفارش خاص
    public function show($id, Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $order = Order::with('items.product')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['order' => $order], 200);
    }

    // تغییر وضعیت سفارش (برای ادمین یا خودکار)
    public function updateStatus($id, Request $request)
    {
        $order = Order::find($id);
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = $request->status;
        $payment_status = $request->payment_status;

        if ($status) {
            $order->status = $status;
        }

        if ($payment_status) {
            $order->payment_status = $payment_status;
        }

        $order->save();

        return response()->json(['message' => 'Order updated', 'order' => $order->load('items.product')], 200);
    }
}
