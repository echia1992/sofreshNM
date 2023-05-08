<?php

namespace App\Jobs;

use App\Mail\EmailSubAdminNewOrder;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SubAdminEmailForNewOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $order;
    public $store;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Store $store, Order $order)
    {
        $this->store = $store;
        $this->order = $order;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Mail::to($this->store->email)->later(
            now()->addSeconds(4),
            new EmailSubAdminNewOrder($this->store, $this->order)
        );
    }
}
