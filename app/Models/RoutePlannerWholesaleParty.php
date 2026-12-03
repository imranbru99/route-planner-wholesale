<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleParty extends Model
{
    protected $table = 'b0824_party';

    protected $fillable = ['account_name', 'contact_name', 'location_name', 'window_start', 'window_end', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
