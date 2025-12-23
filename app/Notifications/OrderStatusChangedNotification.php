<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class OrderStatusChangedNotification extends Notification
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
                    ->subject('Order Status Updated')
                    ->line("Your order #{$this->data['order_id']} status changed to {$this->data['status']}.");
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Your order #{$this->data['order_id']} status changed to {$this->data['status']}.",
        ];
    }
}
