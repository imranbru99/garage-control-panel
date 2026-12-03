<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelDiary extends Model
{
    protected $table = 'b0758_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'witness_name', 'minutes_spent', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
