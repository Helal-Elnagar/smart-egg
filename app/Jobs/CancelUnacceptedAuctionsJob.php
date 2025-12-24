<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Auction\Models\Auction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CancelUnacceptedAuctionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;

    public function handle(): void
    {
        $minutes = (int) setting('auction_acceptance_timeout_hours', 48);
        if ($minutes < 1) {
            $minutes = 1;
        }
        $deadline = Carbon::now()->subMinutes($minutes);

        $baseQuery = Auction::query()
            ->where('status', AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE)
            ->where('updated_at', '<=', $deadline);

        $total = (int) $baseQuery->clone()->count();
        Log::channel('auction_cancel')->info('CancelUnacceptedAuctionsJob started', [
            'deadline_minutes' => $minutes,
            'deadline' => $deadline->toDateTimeString(),
            'pending' => $total,
        ]);

        $updated = 0;
        $baseQuery->orderBy('id')->chunkById(200, function ($chunk) use (&$updated) {
            foreach ($chunk as $auction) {
                $auction->update([
                    'status' => AuctionStatus::CANCELLED,
                    'reason_notes' => 'تم الالغاء لانتهاء مهلة قبول العرض',
                ]);
                $updated++;
            }
        });

        Log::channel('auction_cancel')->info('CancelUnacceptedAuctionsJob completed', [
            'updated' => $updated,
        ]);
    }
}
