<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcelStatusLog extends Model
{
    protected $fillable = [
        'parcel_id', 'changed_by',
        'old_status', 'new_status', 'note',
    ];

    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}