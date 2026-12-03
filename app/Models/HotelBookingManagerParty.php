<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerParty extends Model
{
    protected $table = 'b0551_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'owner_name', 'priority_band', 'location_name'];

    protected $casts = [];
}
