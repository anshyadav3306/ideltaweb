<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProfileCompletionReminder extends Notification
{
    public function __construct(
        private readonly string $profileType,
        private readonly array $missingItems,
        private readonly string $profileUrl,
    ) {}

    public function via(object $notifiable): array
    {
        $preferences = $notifiable->notification_preferences['email'] ?? [];

        return ($preferences['profile_completion'] ?? true) ? ['mail'] : [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $role = $this->profileType === 'mentor' ? 'mentor' : 'student';
        $mail = (new MailMessage)
            ->subject('Complete your iDelta '.$role.' profile')
            ->greeting('Hi '.$notifiable->name.',')
            ->line('Your iDelta '.$role.' profile is missing a few details. Completing it helps us connect you with the right people and keeps your account ready to use.')
            ->line('Please check:');

        foreach ($this->missingItems as $item) $mail->line('• '.$item);

        $mail->action('Complete my profile', $this->profileUrl)
            ->line('You can manage these reminders in your email notification settings.');

        if ($this->profileType === 'mentor') {
            $mail->line('Verification documents are optional. Upload identity and qualification documents if you would also like to request the iDelta Verified badge.');
        }

        return $mail;
    }
}
