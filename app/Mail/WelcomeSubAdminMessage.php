<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeSubAdminMessage extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;

    public $password;

    public $img_url;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
     User $user,
     string $password
    ) {
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Welcome To Sofresh')->view('emails.welcome-subadmin');
    }
}
