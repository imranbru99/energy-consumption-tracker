<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerSupply extends Model
{
    protected $table = 'b0206_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'preferred', 'contact_name', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
