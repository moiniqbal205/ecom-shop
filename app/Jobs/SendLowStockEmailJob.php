<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockAlertMail;
use App\Models\Product;

class SendLowStockEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $productId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $product = Product::find($this->productId);
        if (!$product) return;

        // Optional: guard to avoid spamming (simple approach)
        if ($product->stock_quantity > config('shop.low_stock_threshold')) return;

        try {
            Mail::to(config('shop.admin_email'))
                ->send(new LowStockAlertMail($product, config('shop.low_stock_threshold')));
        } catch (\Exception $e) {
            \Log::error("Failed to send low stock email for product ID {$this->productId}: " . $e->getMessage());
            throw $e;
        }
    }
}
