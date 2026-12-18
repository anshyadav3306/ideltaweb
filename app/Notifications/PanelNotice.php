<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PanelNotice extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $title,
        public readonly string $message,
        public readonly ?string $url = null,
        public readonly string $emailPreference = 'account_updates',
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        $emailPreferences = $notifiable->notification_preferences['email'] ?? [];

        if (($emailPreferences[$this->emailPreference] ?? true) === true) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->subject($this->title)->greeting('Hello '.$notifiable->name)->line($this->message);

        return $this->url ? $mail->action('Open iDelta', $this->url) : $mail->line('You can review this update from your iDelta notifications.');
    }

    /** @return array{title: string, message: string, url: ?string} */
    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title, 'message' => $this->message, 'url' => $this->url, 'email_preference' => $this->emailPreference];
    }
}
