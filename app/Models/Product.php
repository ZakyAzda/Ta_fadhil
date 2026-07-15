<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Product extends Model
{
    protected $fillable = ['name', 'price', 'cost_price', 'stock', 'image', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);

    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
