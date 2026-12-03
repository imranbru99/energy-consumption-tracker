<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerRecord extends Model
{
    protected $table = 'b0206_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'owner_name', 'tax_amount', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
