<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    protected $fillable = [
        'feedback_date',
        'subject',
        'category',
        'details',
        'status',
        'user_id',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function feedbackReplies(){
        return $this->hasMany(Reply::class, 'feedback_id');
    }
}
