<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleCash extends Model
{
    protected $table = 'b0824_cash';

    protected $fillable = ['reference_code', 'chase_on', 'approved_flag', 'money_note', 'issued_on', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'issued_on' => 'date'];
}
