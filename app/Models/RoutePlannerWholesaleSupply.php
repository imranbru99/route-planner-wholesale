<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleSupply extends Model
{
    protected $table = 'b0824_supply';

    protected $fillable = ['contact_name', 'quality_ok', 'warehouse_name', 'pack_qty', 'last_cost', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
