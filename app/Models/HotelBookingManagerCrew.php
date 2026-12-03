<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerCrew extends Model
{
    protected $table = 'b0551_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'hired_on', 'station_name', 'overtime_ok'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
