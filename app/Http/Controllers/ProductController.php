<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::query()
                ->orderBy('name')
                ->paginate(12)
                ->through(fn ($p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price_cents' => $p->price_cents,
                    'stock_quantity' => $p->stock_quantity,
                ]),
        ]);
    }
}
