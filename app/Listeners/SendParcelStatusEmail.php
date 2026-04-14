<?php

namespace App\Listeners;

use App\Events\ParcelStatusUpdated;
use App\Mail\ParcelCreatedMail;
use App\Mail\ParcelStatusChangedMail;
use Illuminate\Support\Facades\Mail;

class SendParcelStatusEmail
{
    public function handle(ParcelStatusUpdated $event): void
    {
        $parcel = $event->parcel->load([
            'originAgency.city',
            'destinationAgency.city',
        ]);

        // Email de création : vers expéditeur
        if ($event->newStatus === 'enregistre') {
            // On envoie à l'email du caissier créateur (représente l'expéditeur)
            // ou on peut ajouter sender_email dans la table — ici on notifie le destinataire si email fourni
            if ($parcel->recipient_email) {
                Mail::to($parcel->recipient_email)
                    ->send(new ParcelCreatedMail($parcel));
            }
            return;
        }

        // Email changement de statut : vers destinataire
        if ($parcel->recipient_email) {
            Mail::to($parcel->recipient_email)
                ->send(new ParcelStatusChangedMail($parcel, $event->newStatus));
        }
    }
}