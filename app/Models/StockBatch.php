<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockBatch extends Model
{
    use HasFactory;

    protected $fillable = ['date', 'batch_code'];

    // Relasi: Satu Batch punya banyak detail stok
    public function stocks()
    {
        return $this->hasMany(Stock::class, 'stock_batch_id');
    }
}
