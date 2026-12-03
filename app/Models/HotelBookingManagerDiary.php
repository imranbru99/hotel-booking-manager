<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerDiary extends Model
{
    protected $table = 'b0551_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
