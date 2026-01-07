<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\SendLowStockEmailJob;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            $cart = Cart::where('user_id', $user->id)->firstOrFail();

            $items = $cart->items()->with('product')->lockForUpdate()->get();
            abort_if($items->isEmpty(), 422, 'Cart is empty.');

            foreach ($items as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();

                abort_if($item->quantity > $product->stock_quantity, 422, "Not enough stock for {$product->name}");

                // record the sale
                Sale::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price_cents' => $product->price_cents,
                    'sold_at' => now(),
                ]);

                // decrement stock
                $product->decrement('stock_quantity', $item->quantity);

                // low stock notification trigger
                if ($product->stock_quantity <= config('shop.low_stock_threshold')) {
                    SendLowStockEmailJob::dispatch($product->id);
                }
            }

            // clear cart
            $cart->items()->delete();
        });

        return redirect('/products')->with('success', 'Checkout complete!');
    }
}
