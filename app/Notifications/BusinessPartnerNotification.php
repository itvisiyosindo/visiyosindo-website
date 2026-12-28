<?php

namespace App\Notifications;

use App\Models\BusinessPartnerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BusinessPartnerNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly BusinessPartnerApplication $application,
        private readonly string $event = 'registered'
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $isPayment = $this->event === 'payment_uploaded';

        return [
            'type' => 'business_partner',
            'event' => $this->event,
            'title' => $isPayment
                ? 'Bukti Bayar Business Partner Masuk'
                : 'Pendaftaran Business Partner Baru',
            'message' => $isPayment
                ? "{$this->application->full_name} ({$this->application->registration_code}) mengunggah bukti pembayaran."
                : "{$this->application->full_name} mendaftar sebagai {$this->application->category_label} ({$this->application->registration_code}).",
            'url' => route('dashboard.business-partners.show', $this->application->id),
            'icon' => 'briefcase',
            'application_id' => $this->application->id,
            'registration_code' => $this->application->registration_code,
        ];
    }
}
