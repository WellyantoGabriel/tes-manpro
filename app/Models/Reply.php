<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    /** @use HasFactory<\Database\Factories\ReplyFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'feedback_id',
        'reply_content',
    ];

    function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
