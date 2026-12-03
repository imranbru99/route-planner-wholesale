<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleDiary extends Model
{
    protected $table = 'b0824_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'closed_flag', 'entry_body', 'attachment_ref', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
