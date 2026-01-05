<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'cart';

    public function getCart()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $cart = $user->cart()->firstOrCreate(['user_id' => $user->id]);
            $this->migrateSessionToDatabase($cart);
            return $cart->loadMissing('items.product');
        }

        // مهمان: شیء فیک شبیه مدل Cart
        $sessionCart = $this->getSessionCart();

        return new class($sessionCart) {
            public $items;

            public function __construct(Collection $items)
            {
                $this->items = $items->map(fn($item) => (object) $item);
            }

            public function loadMissing($relation) { return $this; }
        };
    }

    public function add(int $productId, int $quantity = 1, array $attributes = []): self
    {
        $product = Product::findOrFail($productId);

        if (!Auth::check()) {
            $this->addToSession($productId, $quantity, $product->price, $attributes);
            return $this;
        }

        $cart = $this->getCart();
        $cart->items()->updateOrCreate(
            ['product_id' => $productId],
            [
                'quantity'   => \DB::raw("quantity + {$quantity}"),
                'price'      => $product->price,
                'attributes' => $attributes,
            ]
        );

        return $this;
    }

    public function update(int $productId, int $quantity): self
    {
        if (!Auth::check()) {
            $this->updateSession($productId, $quantity);
            return $this;
        }

        $cart = $this->getCart();

        if ($quantity <= 0) {
            $cart->items()->where('product_id', $productId)->delete();
        } else {
            $cart->items()->updateOrCreate(
                ['product_id' => $productId],
                ['quantity' => $quantity]
            );
        }

        return $this;
    }

    public function remove(int $productId): self
    {
        if (!Auth::check()) {
            $this->removeFromSession($productId);
            return $this;
        }

        $this->getCart()->items()->where('product_id', $productId)->delete();
        return $this;
    }

    public function clear(): self
    {
        if (!Auth::check()) {
            Session::forget($this->sessionKey);
            return $this;
        }

        $this->getCart()->items()->delete();
        return $this;
    }

    public function totalItems(): int
    {
        return Auth::check()
            ? $this->getCart()->items->sum('quantity')
            : $this->getSessionCart()->sum('quantity');
    }

    public function totalPrice(): float
    {
        return Auth::check()
            ? $this->getCart()->items->sum(fn($i) => $i->price * $i->quantity)
            : $this->getSessionCart()->sum(fn($i) => $i['price'] * $i['quantity']);
    }

    public function formattedTotalPrice(): string
    {
        return number_format($this->totalPrice()) . ' تومان';
    }

    // متدهای کمکی سشن — مهم!

    private function getSessionCart(): Collection
    {
        return collect(Session::get($this->sessionKey, []));
        // همیشه Collection برمی‌گردونه — حتی اگر آرایه باشه
    }

    private function addToSession(int $productId, int $quantity, float $price, array $attributes): void
    {
        $cart = $this->getSessionCart();

        if ($cart->has($productId)) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart->put($productId, [
                'product_id'  => $productId,
                'price'       => $price,
                'quantity'    => $quantity,
                'attributes'  => $attributes,
            ]);
        }

        Session::put($this->sessionKey, $cart->toArray());
    }

    private function updateSession(int $productId, int $quantity): void
    {
        $cart = $this->getSessionCart();

        if ($quantity <= 0) {
            $cart->forget($productId);
        } else {
            $cart[$productId]['quantity'] = $quantity;
        }

        Session::put($this->sessionKey, $cart->toArray());
    }

    private function removeFromSession(int $productId): void
    {
        $cart = $this->getSessionCart();
        $cart->forget($productId);
        Session::put($this->sessionKey, $cart->toArray());
    }

    private function migrateSessionToDatabase($cart): void
    {
        $sessionCart = $this->getSessionCart();

        if ($sessionCart->isNotEmpty()) {
            foreach ($sessionCart as $item) {
                $cart->items()->updateOrCreate(
                    ['product_id' => $item['product_id']],
                    [
                        'quantity'   => $item['quantity'],
                        'price'      => $item['price'],
                        'attributes' => $item['attributes'] ?? [],
                    ]
                );
            }
            Session::forget($this->sessionKey);
        }
    }
}
