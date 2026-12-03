<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleCrew extends Model
{
    protected $table = 'b0824_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'emergency_name', 'language_name', 'hourly_rate'];

    protected $casts = ['hired_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
