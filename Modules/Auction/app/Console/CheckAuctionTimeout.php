<?php

namespace Modules\Auction\App\Console;

use Illuminate\Console\Command;
use Modules\Auction\App\Models\Auction;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Setting\Models\Setting;
use Carbon\Carbon;

class CheckAuctionTimeout extends Command
{
    protected $signature = 'auction:check-timeout';
    protected $description = 'Check for auctions that have timed out';

    public function handle()
    {
        $offerTimeoutHours = Setting::where('key', 'auction_offer_timeout_hours')->value('value') ?? 24;
        
        $timeoutDate = Carbon::now()->subHours((int)$offerTimeoutHours);

        // Find auctions waiting for offers that have exceeded the timeout
        $auctions = Auction::where('status', AuctionStatus::WAITING_FOR_OFFERS)
            ->where('created_at', '<', $timeoutDate)
            ->get();

        foreach ($auctions as $auction) {
            if ($auction->offers()->count() == 0) {
                $auction->update(['status' => AuctionStatus::CLOSED]);
                $this->info("Closed auction {$auction->id} due to no offers.");
            } else {
                // If there are offers, maybe we change status to waiting for acceptance?
                // The user requirements implied strict timeout for offers.
                // We'll update to WAITING_FOR_OFFER_ACCEPTANCE to indicate bidding is over.
                $auction->update(['status' => AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE]);
                $this->info("Auction {$auction->id} moved to waiting for acceptance.");
            }
        }
    }
}
