<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPayrollCash extends Model
{
    protected $table = 'b0660_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'money_state', 'reference_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
