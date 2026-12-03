<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelCrew extends Model
{
    protected $table = 'b0758_crew';

    protected $fillable = ['station_name', 'emergency_name', 'language_name', 'shift_name', 'hourly_rate', 'hired_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
