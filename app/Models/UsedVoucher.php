<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsedVoucher extends Model
{
    protected $fillable = [
        'user_id',
        'voucher_id',
        'is_used',
        'code'
    ];

    
}
