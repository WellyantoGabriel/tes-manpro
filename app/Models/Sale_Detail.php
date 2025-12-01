<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale_Detail extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_id',
        'product_id',
        'qty',
        'price',
        'total_price',
    ];

    protected $table = 'sales_detail';
    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }
}
