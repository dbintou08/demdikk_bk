<?php

namespace App\Listeners;

use App\Events\ParcelStatusUpdated;
use App\Models\ParcelStatusLog;

class LogParcelStatus
{
    public function handle(ParcelStatusUpdated $event): void
    {
        ParcelStatusLog::create([
            'parcel_id'  => $event->parcel->id,
            'changed_by' => $event->changedBy->id,
            'old_status' => $event->oldStatus,
            'new_status' => $event->newStatus,
            'note'       => $event->note,
        ]);
    }
}