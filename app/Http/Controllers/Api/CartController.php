<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'attributes' => 'nullable|array'
        ]);

        $product = Product::findOrFail($request->product_id);

        $item = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($item) {

            $item->quantity += $request->quantity;

            if ($request->attributes) {
                $item->attributes = $request->attributes;  // ← بدون json_encode
            }

            $item->save();

        } else {

            $item = CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'attributes' => $request->attributes,     // ← بدون json_encode
            ]);
        }

        return response()->json([
            'message' => 'Product added to cart',
            'cart_item' => $item->load('product')
        ], 201);
    }

    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        return response()->json([
            'cart' => $cartItems,
            'total' => $total
        ]);
    }
}
