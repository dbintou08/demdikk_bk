<?php

namespace App\Events;

use App\Models\Parcel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ParcelRegistered
{
    use Dispatchable, SerializesModels;

    public function __construct(public Parcel $parcel) {}
}