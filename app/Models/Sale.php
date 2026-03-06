<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\product;

class Sale extends Model
{
    protected $fillable = [
    'product_id',
    'quantity',
    'total_price',
];
public function product()
{
    return $this->belongsTo(Product::class);
}
}