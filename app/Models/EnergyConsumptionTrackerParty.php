<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerParty extends Model
{
    protected $table = 'b0206_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'opened_on', 'tax_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
