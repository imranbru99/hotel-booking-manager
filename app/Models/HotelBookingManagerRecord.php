<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerRecord extends Model
{
    protected $table = 'b0551_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'owner_name', 'quantity_count', 'renewal_on'];

    protected $casts = ['checked_in' => 'boolean', 'renewal_on' => 'date'];
}
