<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Application $application, public string $status) {}

    public function via(object $notifiable): array
    {
        // Adjust once you plug in SMS/WhatsApp channels.
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $code = $this->application->tracking_code;

        $subject = $this->status === 'approved'
            ? 'Maombi yamekubaliwa — Gabriella'
            : 'Maombi yamekataliwa — Gabriella';

        $intro = $this->status === 'approved'
            ? "Maombi ya {$this->application->child_full_name} yamekubaliwa. Namba yako ya ufuatiliaji ni {$code}."
            : "Kwa masikitiko, maombi ya {$this->application->child_full_name} hayajakubaliwa kwa sasa. Unaweza kuwasiliana nasi kwa maelezo zaidi. Namba yako ya ufuatiliaji ni {$code}.";

        return (new MailMessage)
            ->subject($subject)
            ->greeting('Ndugu ' . $this->application->guardian_name)
            ->line($intro)
            ->line('Asante kwa kuwasiliana na Gabriella Children\'s Rehabilitation Centre.')
            ->salutation('Kwa heshima, Timu ya Gabriella');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'tracking_code'  => $this->application->tracking_code,
            'status'         => $this->status,
        ];
    }
}