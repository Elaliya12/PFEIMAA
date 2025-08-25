<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class RapportStatusNotification extends Notification
{
    use Queueable;

    protected $rapport;

    public function __construct($rapport)
    {
        $this->rapport = $rapport;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

   
}