<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Other extends Model
{
    protected $fillable = [
        'user_id',
        'category',
        'urgency',
        'object',
        'desc',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
