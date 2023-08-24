<?php

namespace App\Console\Commands;

use App\Models\FreeDelivery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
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
    public function handle() {

        $deactivateFreeDelivery = FreeDelivery::where('is_active', true)
            ->with('deliveryPointsOnFreeDelivery')
            ->whereDay('end_date', '<=', now())
            ->whereTime('end_date', '<=',  now())
            ->first();

        Log::info($deactivateFreeDelivery);

        
        $activateFreeDelivery = FreeDelivery::where('is_active', false)
            ->with('deliveryPointsOnFreeDelivery')
            ->whereDay('start_date', '>=', now())
            ->whereTime('start_date', '>=', now())
            ->first();

        Log::info($activateFreeDelivery);


        if (is_null($deactivateFreeDelivery)){
            return;
        }

        if (is_null($activateFreeDelivery)){
            return;
        }

        DB::transaction(function () use($deactivateFreeDelivery) {
            $deactivateFreeDelivery->toggleStatus();
            $deactivateFreeDelivery->deliveryPointsOnFreeDelivery()->updateMany(['is_active' => false]);
        });

        DB::transaction(function () use($activateFreeDelivery) {
            $activateFreeDelivery->toggleStatus();
            $activateFreeDelivery->deliveryPointsOnFreeDelivery()->updateMany(['is_active' => true]);
        });

    }
}
