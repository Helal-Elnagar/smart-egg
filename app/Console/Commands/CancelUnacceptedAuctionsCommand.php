<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\CancelUnacceptedAuctionsJob;
use Illuminate\Support\Facades\Log;

class CancelUnacceptedAuctionsCommand extends Command
{
    protected $signature = 'auction:cancel-unaccepted';
    protected $description = 'Cancel auctions with expired offer acceptance window';

    public function handle(): int
    {
        Log::channel('auction_cancel')->info('Command dispatch: auction:cancel-unaccepted');
        CancelUnacceptedAuctionsJob::dispatch();
        $this->info('Cancellation job dispatched');

        return self::SUCCESS;
    }
}
