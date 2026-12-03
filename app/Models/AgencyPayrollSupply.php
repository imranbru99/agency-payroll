<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollSupply extends Model
{
    protected $table = 'b0660_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'lead_days', 'next_delivery', 'contact_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
