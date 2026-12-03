<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBookingManagerSupply extends Model
{
    protected $table = 'b0551_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'contract_until', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
