<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendVerificationCode extends Notification implements ShouldQueue
{
    use Queueable;

    public $code;
    public $type;
    public $userType;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $code, string $type, string $userType)
    {
        $this->code = $code;
        $this->type = $type;
        $this->userType = $userType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $action = $this->type === 'register' ? 'Registration' : 'Login';
        $portal = ucfirst($this->userType);

        return (new MailMessage)
            ->subject("Your Fix My Property {$action} Code")
            ->greeting("Hello!")
            ->line("You are receiving this email because a {$action} request was made for your {$portal} account.")
            ->line("Your verification code is:")
            ->line("**{$this->code}**")
            ->line("This code will expire in 10 minutes.")
            ->line("If you did not request this code, please ignore this email.")
            ->salutation("Best regards,\nFix My Property Team");
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'code' => $this->code,
            'type' => $this->type,
            'user_type' => $this->userType,
        ];
    }
}