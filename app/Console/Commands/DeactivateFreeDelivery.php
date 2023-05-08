<?php

namespace App\Console\Commands;

use App\Models\FreeDelivery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeactivateFreeDelivery extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deactivate-free-delivery';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate active free delivery at the time specified in the free delivery table';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $check_store_active_free_delivery = FreeDelivery::where('is_active', true)
            ->whereNotNull('store_id')
            ->whereDay('to', now())
            ->first();

        $check_active_free_delivery = FreeDelivery::where('is_active', true)
            ->whereDay('to', now())
            ->first();

        if (is_null($check_store_active_free_delivery)
        && is_null($check_active_free_delivery)) {
            Log::info('no free delivery found for both store and general');

            return;
        }

        if (! is_null($check_store_active_free_delivery)) {
            $check_store_active_free_delivery->delete();

            return;
        }

        if (! is_null($check_active_free_delivery)) {
            $check_active_free_delivery->delete();

            return;
        }
    }
}
