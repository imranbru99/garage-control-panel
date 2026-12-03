<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelRecord extends Model
{
    protected $table = 'b0758_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'quantity_count', 'window_start', 'external_ref'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime'];
}
