<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageControlPanelSupply extends Model
{
    protected $table = 'b0758_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'preferred', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
