<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerCash extends Model
{
    protected $table = 'b0206_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'tax_amount', 'reference_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
