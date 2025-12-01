<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Voucher extends Model
{
    protected $fillable = [
        'voucher_name',
        'voucher_type',
        'voucher_start',
        'voucher_end',
        'voucher_discount',
        'voucher_cashback',
        'voucher_free_product_id',
        'voucher_required_points',
        'voucher_minimum_spend',
        'voucher_discounted_product_id',
        'voucher_quantity'
    ];

    public function freeProduct()
    {
        return $this->belongsTo(Product::class, 'voucher_free_product_id');
    }

    public function discountedProduct()
    {
        return $this->belongsTo(Product::class, 'voucher_discounted_product_id');
    }

    public function userVoucher(): BelongsToMany{
        return $this->belongsToMany(User::class);
    }
}
