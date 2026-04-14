<?php

namespace App\Events;

use App\Models\Parcel;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParcelStatusUpdated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Parcel $parcel,
        public string $oldStatus,
        public string $newStatus,
        public User   $changedBy,
        public ?string $note = null
    ) {}
}