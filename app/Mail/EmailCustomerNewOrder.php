<?php

namespace App\Mail;

use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class EmailCustomerNewOrder extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, Order $order) {
        $this->user = $user;
        $this->order = $order->loadMissing([
            'store',
            'orderDetails' => [
                'product',
                'planType',
                'extraOrders.extra'
            ]
        ]);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        return $this
        ->subject('Your Sofresh Order is confirmed.')
        ->view('emails.customer_order');
    }
}
