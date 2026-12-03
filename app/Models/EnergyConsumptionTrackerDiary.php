<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerDiary extends Model
{
    protected $table = 'b0206_diary';

    protected $fillable = ['owner_name', 'entry_body', 'cost_impact', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
