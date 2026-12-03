<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollRecord extends Model
{
    protected $table = 'b0660_record';

    protected $fillable = ['pay_period', 'worker_name', 'deduction_amt', 'billable', 'window_start', 'sequence_no'];

    protected $casts = ['deduction_amt' => 'decimal:2', 'billable' => 'boolean', 'window_start' => 'datetime'];
}
