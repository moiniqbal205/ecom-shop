<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CartController extends Controller
{
    private function cartForUser(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId]);
    }

    public function show(Request $request)
    {
        $cart = $this->cartForUser($request->user()->id);

        $items = $cart->items()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($i) => [
                'id' => $i->id,
                'product' => [
                    'id' => $i->product->id,
                    'name' => $i->product->name,
                    'price_cents' => $i->product->price_cents,
                    'stock_quantity' => $i->product->stock_quantity,
                ],
                'quantity' => $i->quantity,
                'line_total_cents' => $i->quantity * $i->product->price_cents,
            ]);

        return Inertia::render('Cart/Show', [
            'items' => $items,
            'cart_total_cents' => $items->sum('line_total_cents'),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $cart = $this->cartForUser($request->user()->id);

            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $item = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQty = ($item?->quantity ?? 0) + $data['quantity'];

            abort_if($newQty > $product->stock_quantity, 422, 'Not enough stock.');

            CartItem::updateOrCreate(
                ['cart_id' => $cart->id, 'product_id' => $product->id],
                ['quantity' => $newQty]
            );
        });

        return back();
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($item, $data) {
            $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();

            if ($data['quantity'] === 0) {
                $item->delete();
                return;
            }

            abort_if($data['quantity'] > $product->stock_quantity, 422, 'Not enough stock.');
            $item->update(['quantity' => $data['quantity']]);
        });

        return back();
    }

    public function remove(Request $request, CartItem $item)
    {
        abort_unless($item->cart->user_id === $request->user()->id, 403);
        $item->delete();
        return back();
    }
}
