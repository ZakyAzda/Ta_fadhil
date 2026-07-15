<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'product_id',
        'qty',
        'price',
        'cost_price',
        'total',
        'date',
        'invoice_code',
        'payment_method'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
