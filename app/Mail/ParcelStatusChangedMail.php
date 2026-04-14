<?php

namespace App\Mail;

use App\Models\Parcel;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ParcelStatusChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Parcel $parcel,
        public string $newStatus
    ) {}

    public function envelope(): Envelope
    {
        $subject = match($this->newStatus) {
            'en_transit' => 'Votre colis est en route — ' . $this->parcel->tracking_number,
            'arrive'     => 'Votre colis est arrivé — ' . $this->parcel->tracking_number,
            default      => 'Mise à jour de votre colis — ' . $this->parcel->tracking_number,
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.parcel-status-changed');
    }
}