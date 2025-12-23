<?php

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification as BaseNotification;

class UserCreatedNotification extends BaseNotification
{
    public $data;
    public $channels = ['mail', 'database'];

    public function __construct($data = [])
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
                    ->subject('Welcome!')
                    ->line("Hello {$this->data['name']}, your account has been created.");
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => "Hello {$this->data['name']}, your account has been created.",
        ];
    }
}
