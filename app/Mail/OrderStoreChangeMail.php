<?php

namespace App\Mail;

use App\Models\Store;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStoreChangeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $store;

    public $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Store $store, User $user)
    {
        $this->store = $store;
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Store changed')->view('emails.new-order');
    }
}
