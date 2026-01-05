<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $user = Auth::user(); // ← مهم!

        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'سبد خرید خالی است'], 400);
        }

        // محاسبه مبلغ کل
        $total = $cartItems->sum(fn($item) => $item->quantity * $item->price);

        DB::beginTransaction();

        try {
            // ساخت سفارش
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => 'online',
            ]);

            // اضافه کردن آیتم‌های سفارش
            foreach ($cartItems as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);

                // کم کردن موجودی
                $item->product->decrement('stock', $item->quantity);
            }

            // خالی کردن سبد
            CartItem::where('user_id', $user->id)->delete();

            DB::commit();

            return response()->json([
                'message' => 'سفارش با موفقیت ثبت شد',
                'order' => $order->load('items'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'خطا در ثبت سفارش',
                'detail' => $e->getMessage()
            ], 500);
        }
    }
}
