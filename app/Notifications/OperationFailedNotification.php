<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OperationFailedNotification extends Notification
{
    public $data;
    public $channels = ['mail', 'database'];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return $this->channels;
    }

    public function setChannels(array $channels)
    {
        $this->channels = $channels;
        return $this;
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Operation Failed')
                    ->line("The operation failed: {$this->data['reason']}.");
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "The operation failed: {$this->data['reason']}.",
        ];
    }
}

