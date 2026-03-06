<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $fillable =[
        'name',
        'sku',
        'price',
        'quantity_in_stock',
    ];
}
