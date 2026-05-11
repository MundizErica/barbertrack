<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Haircut extends Model
{
    protected $fillable = [
        'customer_name',
        'price',
    ];
}
