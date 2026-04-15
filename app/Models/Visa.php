<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visa extends Model
{
    protected $fillable = [
        'user_id',
        'visa_type',
        'dest_country',
        'boarding_date',
        'duration',
        'current_docs',
        'desc',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
