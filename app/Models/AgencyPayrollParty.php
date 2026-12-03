<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollParty extends Model
{
    protected $table = 'b0660_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'priority_band', 'channel_name', 'window_start'];

    protected $casts = ['window_start' => 'datetime'];
}
