<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
        protected $fillable = [
        'customer_name',
        'phone',
        'reserved_date',
        'reserved_time',
        'notes',
        'status',
    ];
 
    protected $casts = [
        'reserved_date' => 'date',
    ];

}
