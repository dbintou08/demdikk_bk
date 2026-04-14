<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parcel extends Model
{
    protected $fillable = [
        'created_by', 'origin_agency_id', 'destination_agency_id',
        'tracking_number', 'type', 'quantity', 'weight', 'amount',
        'sender_name', 'sender_phone', 'sender_id_type', 'sender_id_number',
        'recipient_name', 'recipient_phone', 'recipient_address', 'recipient_email',
        'status',
    ];

    // Tarifs par type
    const TARIFS = [
        'valise'    => 5000,
        'enveloppe' => 2000,
        'carton'    => 4000,
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function originAgency()
    {
        return $this->belongsTo(Agency::class, 'origin_agency_id');
    }

    public function destinationAgency()
    {
        return $this->belongsTo(Agency::class, 'destination_agency_id');
    }

    public function statusLogs()
    {
        return $this->hasMany(ParcelStatusLog::class)->orderBy('created_at');
    }

    // Calcul automatique du montant
    public static function calculateAmount(string $type, int $quantity): float
    {
        return (self::TARIFS[$type] ?? 0) * $quantity;
    }

    // Génération du numéro de suivi : DD-YYYYMMDD-XXXXX
    public static function generateTrackingNumber(): string
    {
        do {
            $number = 'DD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        } while (self::where('tracking_number', $number)->exists());

        return $number;
    }
}