<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollCrew extends Model
{
    protected $table = 'b0660_crew';

    protected $fillable = ['role_title', 'shift_name', 'hours_week', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
