<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollDiary extends Model
{
    protected $table = 'b0660_diary';

    protected $fillable = ['owner_name', 'location_name', 'witness_name', 'attachment_ref', 'public_flag', 'happened_on'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
