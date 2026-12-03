<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutePlannerWholesaleRecord extends Model
{
    protected $table = 'b0824_record';

    protected $fillable = ['order_no', 'account_name', 'location_name', 'quantity_count', 'tax_amount', 'renewal_on'];

    protected $casts = ['tax_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
