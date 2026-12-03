<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelParty extends Model
{
    protected $table = 'b0758_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'handler_name', 'external_ref', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
