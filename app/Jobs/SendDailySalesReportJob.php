<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailySalesReportMail;
use App\Models\Sale;

class SendDailySalesReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();

        $sales = Sale::query()
            ->whereBetween('sold_at', [$start, $end])
            ->with('product:id,name')
            ->get();

        $grouped = $sales->groupBy('product_id')->map(function ($rows) {
            $name = $rows->first()->product->name ?? 'Unknown';
            $qty = $rows->sum('quantity');
            $totalCents = $rows->sum(fn ($r) => $r->quantity * $r->price_cents);

            return ['name' => $name, 'qty' => $qty, 'total_cents' => $totalCents];
        })->values()->all();

        $grandTotalCents = collect($grouped)->sum('total_cents');
        $dateLabel = now()->toDateString();

        try {
            Mail::to(config('shop.admin_email'))
                ->send(new DailySalesReportMail($dateLabel, $grouped, $grandTotalCents));
        } catch (\Exception $e) {
            \Log::error("Failed to send daily sales report email: " . $e->getMessage());
            throw $e;
        }
    }
}
