<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MentorApprovedNotice extends Notification
{
    public function __construct(private readonly string $dashboardUrl) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your iDelta mentor profile is approved')
            ->greeting('Congratulations, '.$notifiable->name.'!')
            ->line('Your mentor profile has been approved by the iDelta team.')
            ->line('Your profile can now appear to students. You can manage your teaching details, availability, and sessions from your mentor dashboard.')
            ->action('Open mentor dashboard', $this->dashboardUrl)
            ->line('Thank you for joining iDelta.');
    }

    /** @return array{title: string, message: string, url: string} */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Your mentor profile is approved',
            'message' => 'Your profile is approved and can now appear to students.',
            'url' => $this->dashboardUrl,
        ];
    }
}
