<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumptionTrackerCrew extends Model
{
    protected $table = 'b0206_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
