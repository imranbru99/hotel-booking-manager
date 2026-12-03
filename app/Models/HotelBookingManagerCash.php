<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerCash extends Model
{
    protected $table = 'b0551_cash';

    protected $fillable = ['money_title', 'issued_on', 'method_name', 'money_state', 'receipt_sent', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}
