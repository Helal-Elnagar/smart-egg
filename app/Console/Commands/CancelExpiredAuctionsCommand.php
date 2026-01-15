<?php

namespace App\Console\Commands;

use App\Jobs\CancelExpiredAuctionsJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CancelExpiredAuctionsCommand extends Command
{
    protected $signature = 'auction:cancel-expired';

    protected $description = 'Cancel auctions with expired offer window and no offers';

    public function handle(): int
    {
        Log::channel('auction_cancel')->info('Command dispatch: auction:cancel-expired');
        CancelExpiredAuctionsJob::dispatch();
        $this->info('Cancellation job dispatched');

        return self::SUCCESS;
    }
}
