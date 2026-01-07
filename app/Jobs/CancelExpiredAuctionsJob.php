<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionSupplier;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CancelExpiredAuctionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;

    public function handle(): void
    {
        $minutes = (int) setting('auction_offer_timeout_hours', 24);
        if ($minutes < 1) {
            $minutes = 1;
        }
        $deadline = Carbon::now()->subMinutes($minutes);

        $baseQuery = Auction::query()
            ->where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->where('created_at', '<=', $deadline)
            ->whereDoesntHave('offers');

        $total = (int) $baseQuery->clone()->count();
        Log::channel('auction_cancel')->info('CancelExpiredAuctionsJob started', [
            'deadline_minutes' => $minutes,
            'deadline' => $deadline->toDateTimeString(),
            'pending' => $total,
        ]);

        $updated = 0;
        $suppliersUpdated = 0;
        $baseQuery->orderBy('id')->chunkById(200, function ($chunk) use (&$updated, &$suppliersUpdated) {
            foreach ($chunk as $auction) {
                $auction->update([
                    'status' => AuctionStatus::CANCELLED,
                    'reason_notes' => 'تم الالغاء لعدم وصول عروض اسعار',
                ]);
                $suppliersCount = $auction->supplierAuctions()->count();
                $affected = $auction->supplierAuctions()->update([
                    'status' => AuctionStatus::CANCELLED->value,
                    'closed_at' => now(),
                ]);
                $suppliersUpdated += (int) $affected;
                Log::channel('auction_cancel')->info('AuctionSupplier update attempted', [
                    'auction_id' => $auction->id,
                    'supplier_rows_before' => $suppliersCount,
                    'supplier_rows_updated' => $affected,
                ]);
                if ($affected === 0) {
                    Log::channel('auction_cancel')->warning('No AuctionSupplier rows updated for auction', [
                        'auction_id' => $auction->id,
                        'supplier_rows_before' => $suppliersCount,
                    ]);
                }
                $updated++;
            }
        });

        Log::channel('auction_cancel')->info('CancelExpiredAuctionsJob completed', [
            'updated' => $updated,
            'suppliers_updated' => $suppliersUpdated,
        ]);
        
        $reconciled = \Modules\Auction\Models\AuctionSupplier::query()
            ->whereHas('auction', function ($q) {
                $q->where('status', AuctionStatus::CANCELLED);
            })
            ->where(function ($q) {
                $q->where('status', '!=', AuctionStatus::CANCELLED->value)
                  ->orWhereNull('closed_at');
            })
            ->update([
                'status' => AuctionStatus::CANCELLED->value,
                'closed_at' => now(),
            ]);
        Log::channel('auction_cancel')->info('CancelExpiredAuctionsJob reconciliation completed', [
            'suppliers_reconciled' => (int) $reconciled,
        ]);
    }
}
