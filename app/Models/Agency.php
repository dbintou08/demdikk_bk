<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    protected $fillable = ['city_id', 'name', 'address', 'is_active'];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function parcelsAsOrigin()
    {
        return $this->hasMany(Parcel::class, 'origin_agency_id');
    }

    public function parcelsAsDestination()
    {
        return $this->hasMany(Parcel::class, 'destination_agency_id');
    }
}