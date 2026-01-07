<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;

class Sale extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'price_cents', 'sold_at'];

    protected $casts = [
        'sold_at' => 'datetime',
    ];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
