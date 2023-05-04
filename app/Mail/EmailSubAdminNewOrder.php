<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailSubAdminNewOrder extends Mailable 
{
    use Queueable, SerializesModels;

    public $store;
    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Store $store, Order $order)
    {
        $this->store = $store;
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
        ->subject("New order was made to your store: {$this->store->name}")
        ->view('emails.new-order');
    }
}
