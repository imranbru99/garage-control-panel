<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelCash extends Model
{
    protected $table = 'b0758_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'issued_on', 'due_on', 'net_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
