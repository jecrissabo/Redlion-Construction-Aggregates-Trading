<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class ContactMessageNotification extends Notification
{
    use Queueable;

    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): DatabaseMessage
    {
        return new DatabaseMessage([
            'sender_name'   => $this->data['name'] ?? 'Client',
            'sender_email'  => $this->data['email'] ?? null,
            'phone'         => $this->data['phone'] ?? null,
            'inquiry_type'  => $this->data['inquiry_type'] ?? 'General Inquiry',
            'message'       => $this->data['message'] ?? '',
        ]);
    }

    public function toArray($notifiable): array
    {
        return [
            'sender_name'   => $this->data['name'] ?? 'Client',
            'sender_email'  => $this->data['email'] ?? null,
            'phone'         => $this->data['phone'] ?? null,
            'inquiry_type'  => $this->data['inquiry_type'] ?? 'General Inquiry',
            'message'       => $this->data['message'] ?? '',
        ];
    }
}